<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Usuarios de demostración con perfiles de intereses, para ver "Usuarios y grupos afines" funcionando.
 * Contraseña de todos: Demo1234  (solo para pruebas; NO usar en un sistema real).
 *
 * Ejecutar:  php spark db:seed DemoSeeder
 */
class DemoSeeder extends Seeder
{
    private const PERFILES = [
        'fan_parte3'      => ['partes' => [3],    'personajes' => ['Jotaro Kujo', 'Muhammad Avdol'],                         'generos' => ['Acción', 'Aventura']],
        'fan_parte4'      => ['partes' => [4],    'personajes' => ['Josuke Higashikata (Parte 4)', 'Okuyasu Nijimura', 'Yoshikage Kira'], 'generos' => ['Misterio', 'Comedia']],
        'fan_parte5'      => ['partes' => [5],    'personajes' => ['Giorno Giovanna', 'Bruno Bucciarati'],                  'generos' => ['Acción', 'Drama']],
        'amante_misterio' => ['partes' => [4, 6], 'personajes' => ['Yoshikage Kira', 'Weather Report'],                      'generos' => ['Misterio', 'Sobrenatural']],
        'fan_villanos'    => ['partes' => [1, 3], 'personajes' => ['Dio Brando', 'Kars', 'Diavolo'],                         'generos' => ['Terror', 'Sobrenatural']],
        'aventurero'      => ['partes' => [2, 7], 'personajes' => ['Joseph Joestar', 'Gyro Zeppeli', 'Johnny Joestar'],      'generos' => ['Aventura', 'Comedia']],
    ];

    public function run(): void
    {
        $this->call('TestSeeder'); // asegura que existan partes, personajes y géneros

        $personajes = array_column($this->db->table('characters')->get()->getResultArray(), 'id', 'name');
        $generos    = array_column($this->db->table('genres')->get()->getResultArray(), 'id', 'name');
        $partes     = array_column($this->db->table('jojo_parts')->get()->getResultArray(), 'id', 'number');

        foreach (self::PERFILES as $usuario => $perfil) {
            if ($this->db->table('usuarios')->where('usuario', $usuario)->countAllResults() > 0) {
                continue;
            }

            $this->db->table('usuarios')->insert([
                'usuario'  => $usuario,
                'password' => password_hash('Demo1234', PASSWORD_DEFAULT),
                'rol'      => 'USER',
            ]);
            $id = $this->db->insertID();

            foreach ($perfil['personajes'] as $nombre) {
                if (isset($personajes[$nombre])) {
                    $this->db->table('user_characters')->insert(['user_id' => $id, 'character_id' => $personajes[$nombre], 'weight' => 1.0, 'source' => 'MANUAL']);
                }
            }
            foreach ($perfil['generos'] as $nombre) {
                if (isset($generos[$nombre])) {
                    $this->db->table('user_genres')->insert(['user_id' => $id, 'genre_id' => $generos[$nombre], 'weight' => 1.0, 'source' => 'MANUAL']);
                }
            }
            foreach ($perfil['partes'] as $numero) {
                if (isset($partes[$numero])) {
                    $this->db->table('user_parts')->insert(['user_id' => $id, 'part_id' => $partes[$numero]]);
                }
            }
        }
    }
}
