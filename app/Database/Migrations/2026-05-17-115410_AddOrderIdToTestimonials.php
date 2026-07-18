<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddOrderIdToTestimonials extends Migration
{
    public function up()
    {
        $this->forge->addColumn('testimonials', [
            'order_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'user_id',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('testimonials', 'order_id');
    }
}
