<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPhoneToContacts extends Migration
{
    public function up()
    {
        // Tambah kolom phone setelah email (jika belum ada)
        $fields = $this->db->getFieldNames('contacts');
        if (!in_array('phone', $fields)) {
            $this->forge->addColumn('contacts', [
                'phone' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => true,
                    'default'    => null,
                    'after'      => 'email',
                ],
            ]);
        }
    }

    public function down()
    {
        $this->forge->dropColumn('contacts', 'phone');
    }
}
