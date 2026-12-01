<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tablas del Core del lado del usuario (según el ER aprobado):
 * intentos del test, respuestas, resultados y perfil de intereses (personajes y géneros).
 * Nota: la tabla de usuarios del proyecto es "usuarios" (equivale a "users" del ER).
 */
class CreateCoreUserTables extends Migration
{
    private array $motor = ['ENGINE' => 'InnoDB'];

    private function fk(): array
    {
        return ['type' => 'INT', 'constraint' => 11, 'unsigned' => true];
    }

    public function up(): void
    {
        // quiz_attempts
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'           => ['type' => 'INT', 'constraint' => 11], // igual a usuarios.id (INT con signo)
            'top_character_id'  => $this->fk() + ['null' => true],
            'top_compatibility' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            'taken_at'          => ['type' => 'DATETIME'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('user_id', 'usuarios', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('top_character_id', 'characters', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('quiz_attempts', true, $this->motor);

        // attempt_answers
        $this->forge->addField([
            'attempt_id'  => $this->fk(),
            'question_id' => $this->fk(),
            'option_id'   => $this->fk(),
        ]);
        $this->forge->addPrimaryKey(['attempt_id', 'question_id']);
        $this->forge->addForeignKey('attempt_id', 'quiz_attempts', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('question_id', 'quiz_questions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('option_id', 'quiz_options', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('attempt_answers', true, $this->motor);

        // attempt_results
        $this->forge->addField([
            'attempt_id'    => $this->fk(),
            'character_id'  => $this->fk(),
            'compatibility' => ['type' => 'DECIMAL', 'constraint' => '5,2'],
        ]);
        $this->forge->addPrimaryKey(['attempt_id', 'character_id']);
        $this->forge->addForeignKey('attempt_id', 'quiz_attempts', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('character_id', 'characters', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('attempt_results', true, $this->motor);

        // user_characters (perfil: personajes afines)
        $this->forge->addField([
            'user_id'      => ['type' => 'INT', 'constraint' => 11],
            'character_id' => $this->fk(),
            'weight'       => ['type' => 'DECIMAL', 'constraint' => '4,3'],
            'source'       => ['type' => 'ENUM', 'constraint' => ['TEST', 'MANUAL'], 'default' => 'TEST'],
        ]);
        $this->forge->addPrimaryKey(['user_id', 'character_id']);
        $this->forge->addForeignKey('user_id', 'usuarios', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('character_id', 'characters', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('user_characters', true, $this->motor);

        // user_genres (perfil: géneros afines)
        $this->forge->addField([
            'user_id'  => ['type' => 'INT', 'constraint' => 11],
            'genre_id' => $this->fk(),
            'weight'   => ['type' => 'DECIMAL', 'constraint' => '4,3'],
            'source'   => ['type' => 'ENUM', 'constraint' => ['TEST', 'MANUAL'], 'default' => 'TEST'],
        ]);
        $this->forge->addPrimaryKey(['user_id', 'genre_id']);
        $this->forge->addForeignKey('user_id', 'usuarios', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('genre_id', 'genres', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('user_genres', true, $this->motor);
    }

    public function down(): void
    {
        foreach (['user_genres', 'user_characters', 'attempt_results', 'attempt_answers', 'quiz_attempts'] as $tabla) {
            $this->forge->dropTable($tabla, true);
        }
    }
}
