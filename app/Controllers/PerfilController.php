<?php

namespace App\Controllers;

use App\Libraries\AffinityService;

/**
 * Perfil de intereses del usuario: ver (test + manual) y editar manualmente.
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

        $partes = $db->table('user_parts up')
            ->select('p.number, p.title')
            ->join('jojo_parts p', 'p.id = up.part_id')
            ->where('up.user_id', $id)->orderBy('p.number')->get()->getResultArray();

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
            'partes'     => $partes,
            'generos'    => $generos,
            'historial'  => $historial,
        ]);
    }

    /** Formulario para seleccionar personajes favoritos, partes y géneros. */
    public function editar()
    {
        $db = db_connect();
        $id = $this->usuarioId();

        $personajes = $db->table('characters c')
            ->select('c.id, c.name, p.number AS parte_numero, p.title AS parte_titulo')
            ->join('jojo_parts p', 'p.id = c.part_id')
            ->orderBy('p.number')->orderBy('c.name')->get()->getResultArray();

        $porParte = [];
        foreach ($personajes as $c) {
            $porParte[$c['parte_numero'] . '|' . $c['parte_titulo']][] = $c;
        }

        return view('perfil/editar', [
            'titulo'      => 'Editar mis intereses',
            'porParte'    => $porParte,
            'partes'      => $db->table('jojo_parts')->orderBy('number')->get()->getResultArray(),
            'generos'     => $db->table('genres')->orderBy('name')->get()->getResultArray(),
            'selPersonajes' => array_column($db->table('user_characters')->where('user_id', $id)->get()->getResultArray(), 'source', 'character_id'),
            'selPartes'   => array_column($db->table('user_parts')->where('user_id', $id)->get()->getResultArray(), 'part_id'),
            'selGeneros'  => array_column($db->table('user_genres')->where('user_id', $id)->get()->getResultArray(), 'source', 'genre_id'),
        ]);
    }

    public function guardar()
    {
        // VALIDACIÓN EN SERVIDOR: cada id enviado debe existir (no se confía en las casillas del HTML)
        $reglas = [
            'characters.*' => ['label' => 'Personaje', 'rules' => 'permit_empty|is_natural_no_zero|is_not_unique[characters.id]'],
            'parts.*'      => ['label' => 'Parte', 'rules' => 'permit_empty|is_natural_no_zero|is_not_unique[jojo_parts.id]'],
            'genres.*'     => ['label' => 'Género', 'rules' => 'permit_empty|is_natural_no_zero|is_not_unique[genres.id]'],
        ];

        if (! $this->validate($reglas)) {
            return redirect()->back()->withInput()->with('errores', $this->validator->getErrors());
        }

        (new AffinityService())->guardarInteresesManuales(
            $this->usuarioId(),
            (array) $this->request->getPost('characters'),
            (array) $this->request->getPost('parts'),
            (array) $this->request->getPost('genres')
        );

        return redirect()->to('/perfil')->with('exito', 'Tus intereses se actualizaron correctamente.');
    }
}
