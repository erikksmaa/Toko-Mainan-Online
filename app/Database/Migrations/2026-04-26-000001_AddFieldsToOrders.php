<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFieldsToOrders extends Migration
{
    public function up()
    {
        // Tambah kolom baru ke tabel orders
        $fields = [
            'subtotal_amount' => [
                'type'          => 'DECIMAL',
                'constraint'    => '12,2',
                'null'          => true,
                'default'       => 0,
                'after'         => 'total_amount',
            ],
            'ongkir' => [
                'type'          => 'INT',
                'null'          => true,
                'default'       => 10000,
                'after'         => 'subtotal_amount',
            ],
            'biaya_admin' => [
                'type'          => 'INT',
                'null'          => true,
                'default'       => 2500,
                'after'         => 'ongkir',
            ],
            'refund_amount' => [
                'type'          => 'DECIMAL',
                'constraint'    => '12,2',
                'null'          => true,
                'default'       => null,
                'after'         => 'payment_receipt',
            ],
            'cancelled_at' => [
                'type'          => 'DATETIME',
                'null'          => true,
                'default'       => null,
                'after'         => 'refund_amount',
            ],
        ];

        $this->forge->addColumn('orders', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('orders', ['subtotal_amount', 'ongkir', 'biaya_admin', 'refund_amount', 'cancelled_at']);
    }
}
