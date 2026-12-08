<?php

namespace App\Controllers;

use App\Libraries\AffinityService;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Anime para el usuario: recomendados según su perfil, catálogo completo y ficha de cada anime.
 */
class CatalogoAnimeController extends BaseController
{
    private function usuarioId(): int
    {
        return (int) session()->get('userId');
    }

    /** Géneros de cada anime: [anime_id => [nombres]] */
    private function generosPorAnime(): array
    {
        $filas = db_connect()->table('anime_genres ag')->select('ag.anime_id, g.name')
            ->join('genres g', 'g.id = ag.genre_id')->orderBy('g.name')->get()->getResultArray();

        $mapa = [];
        foreach ($filas as $f) {
            $mapa[$f['anime_id']][] = $f['name'];
        }

        return $mapa;
    }

    public function recomendados()
    {
        $tienePerfil = db_connect()->table('user_genres')->where('user_id', $this->usuarioId())->countAllResults() > 0;

        return view('anime/recomendados', [
            'titulo'          => 'Anime recomendado',
            'tienePerfil'     => $tienePerfil,
            'recomendaciones' => (new AffinityService())->recomendarAnime($this->usuarioId()),
        ]);
    }

    public function catalogo()
    {
        $animes  = db_connect()->table('animes')->orderBy('title')->get()->getResultArray();
        $generos = $this->generosPorAnime();

        foreach ($animes as &$a) {
            $a['generos'] = $generos[$a['id']] ?? [];
        }
        unset($a);

        return view('anime/catalogo', ['titulo' => 'Catálogo de anime', 'animes' => $animes]);
    }

    public function ficha(int $id)
    {
        $anime = db_connect()->table('animes')->where('id', $id)->get()->getRowArray();
        if (! $anime) {
            throw PageNotFoundException::forPageNotFound('Anime no encontrado.');
        }

        // ¿Cuánto coincide con mi perfil? (si no coincide en nada, no aparece en las recomendaciones)
        $coincidencia = null;
        foreach ((new AffinityService())->recomendarAnime($this->usuarioId()) as $r) {
            if ((int) $r['id'] === $id) {
                $coincidencia = $r;
                break;
            }
        }

        return view('anime/ficha', [
            'titulo'       => $anime['title'],
            'anime'        => $anime,
            'generos'      => $this->generosPorAnime()[$id] ?? [],
            'coincidencia' => $coincidencia,
            'detalle'      => (new AffinityService())->detalleAnime($this->usuarioId(), $id),
        ]);
    }
}
