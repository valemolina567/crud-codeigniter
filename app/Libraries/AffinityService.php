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
     * A y B: calcula la compatibilidad con cada personaje y el peso normalizado de cada género
     * RECORRIENDO LAS TABLAS a partir de un intento guardado:
     *
     *   usuarios → quiz_attempts → attempt_answers → quiz_options → option_*_weights → characters / genres
     *
     * @return array{personajes: array<int,float>, generos: array<int,float>}
     */
    public function calcularDesdeIntento(int $intentoId): array
    {
        $db = db_connect();

        return [
            'personajes' => $this->porcentajes($db, 'option_character_weights', 'character_id', $intentoId, 100.0),
            'generos'    => $this->porcentajes($db, 'option_genre_weights', 'genre_id', $intentoId, 1.0),
        ];
    }

    /**
     * Fórmula: ( Σ peso de las opciones elegidas ÷ Σ del peso máximo de cada pregunta ) × escala
     * escala = 100 para personajes (porcentaje) y 1 para géneros (valor entre 0 y 1).
     * Las dos sumas salen de JOIN entre tablas, partiendo de las respuestas del intento.
     */
    private function porcentajes($db, string $tabla, string $columna, int $intentoId, float $escala): array
    {
        // Σ de los pesos de las opciones ELEGIDAS:
        //   attempt_answers (lo que respondió) → option_*_weights (qué pesa cada opción) → personaje / género
        $obtenido = [];
        $filas = $db->table('attempt_answers aa')
            ->select("w.{$columna} AS clave, SUM(w.weight) AS total")
            ->join("{$tabla} w", 'w.option_id = aa.option_id')
            ->where('aa.attempt_id', $intentoId)
            ->groupBy("w.{$columna}")
            ->get()->getResultArray();
        foreach ($filas as $f) {
            $obtenido[(int) $f['clave']] = (float) $f['total'];
        }

        // Σ del peso MÁXIMO posible en cada pregunta respondida:
        //   attempt_answers (qué preguntas respondió) → quiz_options (TODAS las opciones de esa pregunta)
        //   → option_*_weights → se toma el MAX por (pregunta, personaje) y luego se suma por personaje
        $maximo = [];
        $filas = $db->table('attempt_answers aa')
            ->select("aa.question_id, w.{$columna} AS clave, MAX(w.weight) AS m")
            ->join('quiz_options o', 'o.question_id = aa.question_id')
            ->join("{$tabla} w", 'w.option_id = o.id')
            ->where('aa.attempt_id', $intentoId)
            ->groupBy("aa.question_id, w.{$columna}")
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
     * Detalle del cálculo para UN personaje de UN intento: por cada pregunta, la opción que eligió el
     * usuario, el peso que esa opción da al personaje y el máximo posible de la pregunta.
     * Sirve para mostrar el recorrido de tablas y comprobar la fórmula a mano.
     *
     * @return array<int, array{pregunta: string, opcion: string, peso: int, maximo: int}>
     */
    public function detalleCalculo(int $intentoId, int $personajeId): array
    {
        $personajeId = (int) $personajeId;

        $filas = db_connect()->table('attempt_answers aa')
            ->select('q.text AS pregunta, o.text AS opcion, COALESCE(w.weight, 0) AS peso, '
                . '(SELECT COALESCE(MAX(w2.weight), 0) FROM quiz_options o2 '
                . 'JOIN option_character_weights w2 ON w2.option_id = o2.id '
                . "WHERE o2.question_id = aa.question_id AND w2.character_id = {$personajeId}) AS maximo", false)
            ->join('quiz_questions q', 'q.id = aa.question_id')
            ->join('quiz_options o', 'o.id = aa.option_id')
            ->join('option_character_weights w', "w.option_id = o.id AND w.character_id = {$personajeId}", 'left')
            ->where('aa.attempt_id', $intentoId)
            ->orderBy('q.position')->orderBy('q.id')
            ->get()->getResultArray();

        foreach ($filas as &$f) {
            $f['peso']   = (int) $f['peso'];
            $f['maximo'] = (int) $f['maximo'];
        }
        unset($f);

        return $filas;
    }

    /**
     * Guarda el intento completo y actualiza el perfil de intereses.
     * Las selecciones MANUALES del usuario nunca se borran (solo se reemplazan las de origen TEST).
     *
     * @return int id del intento
     */
    public function guardarIntento(int $usuarioId, array $respuestas): int
    {
        $db = db_connect();
        $db->transStart();

        // 1) Se guarda el intento y SUS RESPUESTAS (usuarios → quiz_attempts → attempt_answers)
        $db->table('quiz_attempts')->insert([
            'user_id'           => $usuarioId,
            'top_character_id'  => null,
            'top_compatibility' => 0,
            'taken_at'          => date('Y-m-d H:i:s'),
        ]);
        $intentoId = (int) $db->insertID();

        foreach ($respuestas as $preguntaId => $opcionId) {
            $db->table('attempt_answers')->insert([
                'attempt_id' => $intentoId, 'question_id' => (int) $preguntaId, 'option_id' => (int) $opcionId,
            ]);
        }

        // 2) El resultado se DERIVA recorriendo las tablas a partir de ese intento
        $calculo    = $this->calcularDesdeIntento($intentoId);
        $personajes = $calculo['personajes'];
        $generos    = $calculo['generos'];

        // 3) Se guarda el resultado: personaje principal y ranking completo
        $topId = $personajes ? array_key_first($personajes) : null;
        $db->table('quiz_attempts')->where('id', $intentoId)->update([
            'top_character_id'  => $topId,
            'top_compatibility' => $topId !== null ? round($personajes[$topId], 2) : 0,
        ]);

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

    // =====================================================================
    //  PERFIL DE INTERESES (edición manual)
    // =====================================================================

    /**
     * Guarda la selección manual del usuario (personajes, partes y géneros).
     *  - Lo que el usuario desmarca se elimina.
     *  - Lo que ya estaba (sea de origen TEST o MANUAL) se conserva tal cual.
     *  - Lo que agrega nuevo se guarda con peso 1,0 y origen MANUAL (las partes solo existen o no).
     */
    public function guardarInteresesManuales(int $usuarioId, array $personajes, array $partes, array $generos): void
    {
        $db = db_connect();
        $db->transStart();

        $this->sincronizarPonderado($db, 'user_characters', 'character_id', $usuarioId, $personajes);
        $this->sincronizarPonderado($db, 'user_genres', 'genre_id', $usuarioId, $generos);

        // Partes: tabla sin peso ni origen
        $actuales = array_map('intval', array_column(
            $db->table('user_parts')->where('user_id', $usuarioId)->get()->getResultArray(),
            'part_id'
        ));
        $partes = array_values(array_unique(array_map('intval', $partes)));

        foreach (array_diff($actuales, $partes) as $parteId) {
            $db->table('user_parts')->where(['user_id' => $usuarioId, 'part_id' => $parteId])->delete();
        }
        foreach (array_diff($partes, $actuales) as $parteId) {
            $db->table('user_parts')->insert(['user_id' => $usuarioId, 'part_id' => $parteId]);
        }

        $db->transComplete();
    }

    private function sincronizarPonderado($db, string $tabla, string $columna, int $usuarioId, array $ids): void
    {
        $ids      = array_values(array_unique(array_map('intval', $ids)));
        $actuales = array_map('intval', array_column(
            $db->table($tabla)->select($columna)->where('user_id', $usuarioId)->get()->getResultArray(),
            $columna
        ));

        foreach (array_diff($actuales, $ids) as $id) {
            $db->table($tabla)->where(['user_id' => $usuarioId, $columna => $id])->delete();
        }
        foreach (array_diff($ids, $actuales) as $id) {
            $db->table($tabla)->insert([
                'user_id' => $usuarioId, $columna => $id, 'weight' => 1.0, 'source' => 'MANUAL',
            ]);
        }
    }

    // =====================================================================
    //  D) USUARIOS Y GRUPOS AFINES
    // =====================================================================

    /**
     * Vector de intereses de TODOS los usuarios.
     * Dimensiones: personajes (c:ID), partes (p:ID, peso 1) y géneros (g:ID).
     *
     * @return array<int, array<string, array{peso: float, nombre: string, tipo: string}>>
     */
    public function todosLosPerfiles(): array
    {
        $db      = db_connect();
        $perfiles = [];

        $filas = $db->table('user_characters uc')->select('uc.user_id, uc.character_id, uc.weight, c.name')
            ->join('characters c', 'c.id = uc.character_id')->get()->getResultArray();
        foreach ($filas as $f) {
            $perfiles[(int) $f['user_id']]['c:' . $f['character_id']] = ['peso' => (float) $f['weight'], 'nombre' => $f['name'], 'tipo' => 'personaje'];
        }

        $filas = $db->table('user_parts up')->select('up.user_id, up.part_id, p.number')
            ->join('jojo_parts p', 'p.id = up.part_id')->get()->getResultArray();
        foreach ($filas as $f) {
            $perfiles[(int) $f['user_id']]['p:' . $f['part_id']] = ['peso' => 1.0, 'nombre' => 'Parte ' . $f['number'], 'tipo' => 'parte'];
        }

        $filas = $db->table('user_genres ug')->select('ug.user_id, ug.genre_id, ug.weight, g.name')
            ->join('genres g', 'g.id = ug.genre_id')->get()->getResultArray();
        foreach ($filas as $f) {
            $perfiles[(int) $f['user_id']]['g:' . $f['genre_id']] = ['peso' => (float) $f['weight'], 'nombre' => $f['name'], 'tipo' => 'genero'];
        }

        return $perfiles;
    }

    /** Similitud del coseno entre dos vectores, como porcentaje: ( u·v ÷ (‖u‖ × ‖v‖) ) × 100 */
    public function afinidad(array $u, array $v): float
    {
        $punto = 0.0;
        foreach ($u as $clave => $dato) {
            if (isset($v[$clave])) {
                $punto += $dato['peso'] * $v[$clave]['peso'];
            }
        }

        $normaU = sqrt(array_sum(array_map(static fn ($d) => $d['peso'] ** 2, $u)));
        $normaV = sqrt(array_sum(array_map(static fn ($d) => $d['peso'] ** 2, $v)));

        return ($normaU > 0 && $normaV > 0) ? $punto / ($normaU * $normaV) * 100 : 0.0;
    }

    /**
     * Los 10 usuarios con mayor afinidad (mínimo 30 %), con los intereses compartidos.
     * Un usuario nunca aparece como recomendación de sí mismo.
     */
    public function usuariosAfines(int $usuarioId, int $limite = 10, float $minimo = 30.0): array
    {
        $perfiles = $this->todosLosPerfiles();
        $mio      = $perfiles[$usuarioId] ?? [];
        if ($mio === []) {
            return [];
        }

        $nombres = array_column(
            db_connect()->table('usuarios')->select('id, usuario')->get()->getResultArray(),
            'usuario',
            'id'
        );

        $resultado = [];
        foreach ($perfiles as $otroId => $vector) {
            if ($otroId === $usuarioId || ! isset($nombres[$otroId])) {
                continue;
            }

            $porcentaje = $this->afinidad($mio, $vector);
            if ($porcentaje < $minimo) {
                continue;
            }

            $compartidos = [];
            foreach ($mio as $clave => $dato) {
                if (isset($vector[$clave])) {
                    $compartidos[] = $dato['nombre'];
                }
            }

            $resultado[] = ['usuario' => $nombres[$otroId], 'afinidad' => round($porcentaje, 1), 'compartidos' => $compartidos];
        }

        usort($resultado, static fn ($a, $b) => $b['afinidad'] <=> $a['afinidad']);

        return array_slice($resultado, 0, $limite);
    }

    /**
     * Interés dominante de un vector: el de mayor peso.
     * Desempate (determinista): parte > personaje > género, y luego por clave.
     */
    private function interesDominante(array $vector): ?string
    {
        if ($vector === []) {
            return null;
        }

        $prioridad = ['parte' => 0, 'personaje' => 1, 'genero' => 2];
        $claves    = array_keys($vector);

        usort($claves, static function ($a, $b) use ($vector, $prioridad) {
            return [-$vector[$a]['peso'], $prioridad[$vector[$a]['tipo']], $a]
               <=> [-$vector[$b]['peso'], $prioridad[$vector[$b]['tipo']], $b];
        });

        return $claves[0];
    }

    private function etiquetaGrupo(string $clave, array $dato): string
    {
        switch ($dato['tipo']) {
            case 'parte':
                return 'Fans de la ' . $dato['nombre'];
            case 'personaje':
                return 'Fans de ' . $dato['nombre'];
            default:
                return 'Amantes de ' . mb_strtolower($dato['nombre']);
        }
    }

    /**
     * Grupos de interés (se calculan al vuelo, no se guardan): cada usuario pertenece al grupo de
     * su interés dominante. Se sugieren los grupos de los 3 intereses más fuertes del usuario.
     *
     * @return array<int, array{nombre: string, miembros: int, es_mio: bool}>
     */
    public function gruposDeInteres(int $usuarioId): array
    {
        $perfiles = $this->todosLosPerfiles();
        $mio      = $perfiles[$usuarioId] ?? [];
        if ($mio === []) {
            return [];
        }

        // Cuántos usuarios tiene cada grupo
        $miembros = [];
        foreach ($perfiles as $vector) {
            $dominante = $this->interesDominante($vector);
            if ($dominante !== null) {
                $miembros[$dominante] = ($miembros[$dominante] ?? 0) + 1;
            }
        }

        // Mis 3 intereses más fuertes (mismo criterio de orden que el dominante)
        $prioridad = ['parte' => 0, 'personaje' => 1, 'genero' => 2];
        $claves    = array_keys($mio);
        usort($claves, static function ($a, $b) use ($mio, $prioridad) {
            return [-$mio[$a]['peso'], $prioridad[$mio[$a]['tipo']], $a]
               <=> [-$mio[$b]['peso'], $prioridad[$mio[$b]['tipo']], $b];
        });

        $miDominante = $claves[0];
        $grupos      = [];
        foreach (array_slice($claves, 0, 3) as $clave) {
            if (($miembros[$clave] ?? 0) > 0) {
                $grupos[] = [
                    'nombre'   => $this->etiquetaGrupo($clave, $mio[$clave]),
                    'miembros' => $miembros[$clave],
                    'es_mio'   => $clave === $miDominante,
                ];
            }
        }

        return $grupos;
    }
}
