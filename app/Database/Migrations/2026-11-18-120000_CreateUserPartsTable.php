<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * user_parts: partes de la saga elegidas por el usuario en su perfil de intereses (ER aprobado).
 */
class CreateUserPartsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'user_id' => ['type' => 'INT', 'constraint' => 11], // igual a usuarios.id (INT con signo)
            'part_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        ]);
        $this->forge->addPrimaryKey(['user_id', 'part_id']);
        $this->forge->addForeignKey('user_id', 'usuarios', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('part_id', 'jojo_parts', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('user_parts', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('user_parts', true);
    }
}
