<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddVariantsToProducts extends Migration
{
    public function up()
    {
        $fields = $this->db->getFieldNames('products');
        if (!in_array('variants', $fields)) {
            $this->forge->addColumn('products', [
                'variants' => [
                    'type'    => 'JSON',
                    'null'    => true,
                    'default' => null,
                    'after'   => 'description',
                ],
            ]);
        }
    }

    public function down()
    {
        $this->forge->dropColumn('products', 'variants');
    }
}
