<?php

namespace App\Controllers;

use App\Libraries\AffinityService;

/**
 * Perfil de intereses del usuario y recomendación de anime (Core).
 */
class PerfilController extends BaseController
{
    private function usuarioId(): int
    {
        return (int) session()->get('userId');
    }

    public function index()
    {
        $db = db_connect();
        $id = $this->usuarioId();

        $personajes = $db->table('user_characters uc')
            ->select('uc.weight, uc.source, c.name, c.stand_name, p.number AS parte_numero')
            ->join('characters c', 'c.id = uc.character_id')
            ->join('jojo_parts p', 'p.id = c.part_id')
            ->where('uc.user_id', $id)->orderBy('uc.weight', 'DESC')->get()->getResultArray();

        $generos = $db->table('user_genres ug')
            ->select('ug.weight, ug.source, g.name')
            ->join('genres g', 'g.id = ug.genre_id')
            ->where('ug.user_id', $id)->orderBy('ug.weight', 'DESC')->get()->getResultArray();

        $historial = $db->table('quiz_attempts a')
            ->select('a.id, a.taken_at, a.top_compatibility, c.name AS personaje')
            ->join('characters c', 'c.id = a.top_character_id', 'left')
            ->where('a.user_id', $id)->orderBy('a.taken_at', 'DESC')->orderBy('a.id', 'DESC')
            ->get()->getResultArray();

        return view('perfil/index', [
            'titulo'     => 'Mi perfil de intereses',
            'personajes' => $personajes,
            'generos'    => $generos,
            'historial'  => $historial,
        ]);
    }

    public function anime()
    {
        $tienePerfil = db_connect()->table('user_genres')->where('user_id', $this->usuarioId())->countAllResults() > 0;

        return view('perfil/anime', [
            'titulo'          => 'Anime recomendado',
            'tienePerfil'     => $tienePerfil,
            'recomendaciones' => (new AffinityService())->recomendarAnime($this->usuarioId()),
        ]);
    }
}
