<?php

namespace App\Libraries;

/**
 * Lógica del Core "Perfil de afinidad JoJo" (sección 2 del documento de especificación):
 *  A) compatibilidad con personajes   B) géneros afines
 *  C) recomendación de anime
 */
class AffinityService
{
    private const MIN_GENERO_PERFIL = 0.5; // géneros con peso normalizado >= 0,5 pasan al perfil
    private const TOP_PERSONAJES    = 3;   // los tres primeros personajes se guardan en el perfil

    /**
     * A y B: calcula la compatibilidad con cada personaje y el peso normalizado de cada género.
     *
     * @param array<int,int> $respuestas [question_id => option_id]
     * @return array{personajes: array<int,float>, generos: array<int,float>}
     */
    public function calcular(array $respuestas): array
    {
        $db          = db_connect();
        $preguntaIds = array_map('intval', array_keys($respuestas));
        $opcionIds   = array_map('intval', array_values($respuestas));

        return [
            'personajes' => $this->porcentajes($db, 'option_character_weights', 'character_id', $preguntaIds, $opcionIds, 100.0),
            'generos'    => $this->porcentajes($db, 'option_genre_weights', 'genre_id', $preguntaIds, $opcionIds, 1.0),
        ];
    }

    /**
     * Fórmula: ( Σ peso de las opciones elegidas ÷ Σ del peso máximo de cada pregunta ) × escala
     * escala = 100 para personajes (porcentaje) y 1 para géneros (valor entre 0 y 1).
     */
    private function porcentajes($db, string $tabla, string $columna, array $preguntaIds, array $opcionIds, float $escala): array
    {
        // Σ de los pesos de las opciones elegidas
        $obtenido = [];
        $filas = $db->table($tabla)->select("{$columna} AS clave, SUM(weight) AS total")
            ->whereIn('option_id', $opcionIds)->groupBy($columna)->get()->getResultArray();
        foreach ($filas as $f) {
            $obtenido[(int) $f['clave']] = (float) $f['total'];
        }

        // Σ del peso máximo posible en cada pregunta
        $maximo = [];
        $filas = $db->table("{$tabla} w")->select("o.question_id, w.{$columna} AS clave, MAX(w.weight) AS m")
            ->join('quiz_options o', 'o.id = w.option_id')
            ->whereIn('o.question_id', $preguntaIds)->groupBy("o.question_id, w.{$columna}")
            ->get()->getResultArray();
        foreach ($filas as $f) {
            $clave          = (int) $f['clave'];
            $maximo[$clave] = ($maximo[$clave] ?? 0) + (float) $f['m'];
        }

        $resultado = [];
        foreach ($maximo as $clave => $max) {
            if ($max > 0) {
                $resultado[$clave] = round(($obtenido[$clave] ?? 0) / $max * $escala, 3);
            }
        }
        arsort($resultado);

        return $resultado;
    }

    /**
     * Guarda el intento completo y actualiza el perfil de intereses.
     * Las selecciones MANUALES del usuario nunca se borran (solo se reemplazan las de origen TEST).
     *
     * @return int id del intento
     */
    public function guardarIntento(int $usuarioId, array $respuestas): int
    {
        $calculo    = $this->calcular($respuestas);
        $personajes = $calculo['personajes'];
        $generos    = $calculo['generos'];
        $db         = db_connect();

        $db->transStart();

        $topId  = $personajes ? array_key_first($personajes) : null;
        $topPct = $topId !== null ? round($personajes[$topId], 2) : 0;

        $db->table('quiz_attempts')->insert([
            'user_id'           => $usuarioId,
            'top_character_id'  => $topId,
            'top_compatibility' => $topPct,
            'taken_at'          => date('Y-m-d H:i:s'),
        ]);
        $intentoId = (int) $db->insertID();

        foreach ($respuestas as $preguntaId => $opcionId) {
            $db->table('attempt_answers')->insert([
                'attempt_id' => $intentoId, 'question_id' => (int) $preguntaId, 'option_id' => (int) $opcionId,
            ]);
        }

        foreach ($personajes as $personajeId => $pct) {
            $db->table('attempt_results')->insert([
                'attempt_id' => $intentoId, 'character_id' => $personajeId, 'compatibility' => round($pct, 2),
            ]);
        }

        // ----- Perfil: personajes (top 3, peso = compatibilidad ÷ 100) -----
        $db->table('user_characters')->where(['user_id' => $usuarioId, 'source' => 'TEST'])->delete();
        $manuales = array_column(
            $db->table('user_characters')->select('character_id')->where('user_id', $usuarioId)->get()->getResultArray(),
            'character_id'
        );
        foreach (array_slice($personajes, 0, self::TOP_PERSONAJES, true) as $personajeId => $pct) {
            if (! in_array($personajeId, $manuales)) {
                $db->table('user_characters')->insert([
                    'user_id' => $usuarioId, 'character_id' => $personajeId, 'weight' => round($pct / 100, 3), 'source' => 'TEST',
                ]);
            }
        }

        // ----- Perfil: géneros (peso normalizado >= 0,5) -----
        $db->table('user_genres')->where(['user_id' => $usuarioId, 'source' => 'TEST'])->delete();
        $manualesG = array_column(
            $db->table('user_genres')->select('genre_id')->where('user_id', $usuarioId)->get()->getResultArray(),
            'genre_id'
        );
        foreach ($generos as $generoId => $peso) {
            if ($peso >= self::MIN_GENERO_PERFIL && ! in_array($generoId, $manualesG)) {
                $db->table('user_genres')->insert([
                    'user_id' => $usuarioId, 'genre_id' => $generoId, 'weight' => round($peso, 3), 'source' => 'TEST',
                ]);
            }
        }

        $db->transComplete();

        return $intentoId;
    }

    /**
     * C) Recomendación de anime:
     *    coincidencia(a) = ( Σ w(g) para g ∈ géneros(a) ÷ |géneros(a)| ) × 100
     * Solo se muestran los anime con coincidencia > 0, ordenados por coincidencia y luego por rating.
     */
    public function recomendarAnime(int $usuarioId): array
    {
        $db = db_connect();

        $perfil = [];
        foreach ($db->table('user_genres')->where('user_id', $usuarioId)->get()->getResultArray() as $f) {
            $perfil[(int) $f['genre_id']] = (float) $f['weight'];
        }
        if ($perfil === []) {
            return [];
        }

        $generosDeAnime = [];
        $filas = $db->table('anime_genres ag')->select('ag.anime_id, ag.genre_id, g.name')
            ->join('genres g', 'g.id = ag.genre_id')->get()->getResultArray();
        foreach ($filas as $f) {
            $generosDeAnime[(int) $f['anime_id']][(int) $f['genre_id']] = $f['name'];
        }

        $recomendaciones = [];
        foreach ($db->table('animes')->get()->getResultArray() as $anime) {
            $generos = $generosDeAnime[(int) $anime['id']] ?? [];
            if ($generos === []) {
                continue;
            }

            $suma = 0.0;
            $coinciden = [];
            foreach ($generos as $generoId => $nombre) {
                if (isset($perfil[$generoId])) {
                    $suma += $perfil[$generoId];
                    $coinciden[] = $nombre;
                }
            }

            $coincidencia = $suma / count($generos) * 100;
            if ($coincidencia > 0) {
                $anime['coincidencia'] = round($coincidencia, 1);
                $anime['generos']      = array_values($generos);
                $anime['coinciden']    = $coinciden;
                $recomendaciones[]     = $anime;
            }
        }

        usort($recomendaciones, static function ($a, $b) {
            return [$b['coincidencia'], (float) $b['rating']] <=> [$a['coincidencia'], (float) $a['rating']];
        });

        return $recomendaciones;
    }
}
