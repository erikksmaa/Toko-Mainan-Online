<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddVariantToOrderItems extends Migration
{
    public function up()
    {
        $fields = $this->db->getFieldNames('order_items');
        if (!in_array('variant', $fields)) {
            $this->forge->addColumn('order_items', [
                'variant' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'default'    => null,
                    'after'      => 'product_name',
                ],
            ]);
        }
    }

    public function down()
    {
        $this->forge->dropColumn('order_items', 'variant');
    }
}
