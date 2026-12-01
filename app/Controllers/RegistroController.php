<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

/**
 * Registro público de usuarios. El rol SIEMPRE es USER: nunca se toma del formulario.
 */
class RegistroController extends BaseController
{
    public function formulario()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/bienvenida');
        }

        return view('auth/registro');
    }

    public function registrar()
    {
        helper('seguridad');

        $reglas = [
            'usuario'          => ['label' => 'Usuario', 'rules' => 'required|min_length[3]|max_length[50]|alpha_dash|is_unique[usuarios.usuario]'],
            'password'         => ['label' => 'Contraseña', 'rules' => 'required|min_length[8]|max_length[72]'],
            'password_confirm' => ['label' => 'Confirmación de contraseña', 'rules' => 'required|matches[password]'],
        ];

        $errores = [];
        if (! $this->validate($reglas)) {
            $errores = $this->validator->getErrors();
        }

        $password = (string) $this->request->getPost('password');
        if (($mensaje = error_complejidad_password($password)) && ! isset($errores['password'])) {
            $errores['password'] = $mensaje;
        }

        if ($errores !== []) {
            return redirect()->back()->withInput()->with('errores', $errores);
        }

        $modelo = new UsuarioModel();
        $id     = $modelo->insert([
            'usuario'  => trim((string) $this->request->getPost('usuario')),
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'rol'      => 'USER', // fijo: un registro público nunca crea administradores
        ], true);

        // Inicia sesión automáticamente (mismas claves que AuthController)
        session()->regenerate(true);
        session()->set([
            'isLoggedIn' => true,
            'userId'     => $id,
            'usuario'    => trim((string) $this->request->getPost('usuario')),
            'rol'        => 'USER',
        ]);

        return redirect()->to('/bienvenida');
    }
}
