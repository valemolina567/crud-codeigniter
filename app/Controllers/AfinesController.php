<?php

namespace App\Controllers;

use App\Libraries\AffinityService;

/**
 * Usuarios y grupos con intereses afines (similitud del coseno entre perfiles).
 */
class AfinesController extends BaseController
{
    public function index()
    {
        $id          = (int) session()->get('userId');
        $db          = db_connect();
        $tienePerfil = $db->table('user_characters')->where('user_id', $id)->countAllResults() > 0
            || $db->table('user_genres')->where('user_id', $id)->countAllResults() > 0
            || $db->table('user_parts')->where('user_id', $id)->countAllResults() > 0;

        $servicio = new AffinityService();
        $usuarios = $servicio->usuariosAfines($id);

        // Detalle del cálculo (producto punto y normas) de cada usuario recomendado
        foreach ($usuarios as &$u) {
            $u['detalle'] = $servicio->detalleAfinidad($id, $u['id']);
        }
        unset($u);

        return view('afines/index', [
            'titulo'      => 'Usuarios y grupos afines',
            'tienePerfil' => $tienePerfil,
            'usuarios'    => $usuarios,
            'grupos'      => $servicio->gruposDeInteres($id),
        ]);
    }
}
