<?php

/**
 * Funciones de seguridad reutilizables (se cargan con helper('seguridad')).
 */
if (! function_exists('error_complejidad_password')) {
    /**
     * DATO SENSIBLE: comprueba en el servidor que la contraseña tenga mayúscula, minúscula y número.
     * Devuelve el mensaje de error o null si es válida.
     */
    function error_complejidad_password(string $password): ?string
    {
        if ($password === '') {
            return null;
        }

        if (! preg_match('/[a-z]/', $password) || ! preg_match('/[A-Z]/', $password) || ! preg_match('/\d/', $password)) {
            return 'La contraseña debe tener al menos una mayúscula, una minúscula y un número.';
        }

        return null;
    }
}
