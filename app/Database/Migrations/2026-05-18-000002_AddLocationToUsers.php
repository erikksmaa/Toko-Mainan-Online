<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLocationToUsers extends Migration
{
    public function up()
    {
        $fields = $this->db->getFieldNames('users');

        $toAdd = [];
        if (!in_array('lat', $fields)) {
            $toAdd['lat'] = [
                'type'    => 'DECIMAL',
                'constraint' => '10,7',
                'null'    => true,
                'default' => null,
                'after'   => 'address',
            ];
        }
        if (!in_array('lng', $fields)) {
            $toAdd['lng'] = [
                'type'    => 'DECIMAL',
                'constraint' => '10,7',
                'null'    => true,
                'default' => null,
                'after'   => 'lat',
            ];
        }

        if (!empty($toAdd)) {
            $this->forge->addColumn('users', $toAdd);
        }
    }

    public function down()
    {
        $this->forge->dropColumn('users', ['lat', 'lng']);
    }
}
