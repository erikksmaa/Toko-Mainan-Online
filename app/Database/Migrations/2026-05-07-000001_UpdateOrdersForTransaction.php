<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateOrdersForTransaction extends Migration
{
    public function up()
    {
        // ─── 1. Ubah kolom status (ENUM) ────────────────────────────
        // Karena CI4 Forge tidak support CHANGE langsung untuk ENUM,
        // kita gunakan raw SQL query
        $this->db->query("
            ALTER TABLE `orders`
            MODIFY COLUMN `status` ENUM(
                'pending',
                'waiting_verification',
                'paid',
                'shipped',
                'completed',
                'cancelled',
                'rejected',
                'cod_pending'
            ) NOT NULL DEFAULT 'pending'
        ");

        // ─── 2. Tambah kolom baru ────────────────────────────────────
        $fields = [
            'shipping_courier' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'default'    => null,
                'after'      => 'shipping_address',
            ],
            'shipping_service' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'default'    => null,
                'after'      => 'shipping_courier',
            ],
            'shipping_cost' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
                'default'    => 0,
                'after'      => 'shipping_service',
            ],
            'payment_channel' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'default'    => null,
                'after'      => 'payment_method',
            ],
            'tracking_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'default'    => null,
                'after'      => 'payment_receipt',
            ],
            'paid_at' => [
                'type'    => 'DATETIME',
                'null'    => true,
                'default' => null,
                'after'   => 'cancelled_at',
            ],
            'shipped_at' => [
                'type'    => 'DATETIME',
                'null'    => true,
                'default' => null,
                'after'   => 'paid_at',
            ],
            'completed_at' => [
                'type'    => 'DATETIME',
                'null'    => true,
                'default' => null,
                'after'   => 'shipped_at',
            ],
        ];

        $this->forge->addColumn('orders', $fields);
    }

    public function down()
    {
        // Kembalikan ENUM ke versi semula
        $this->db->query("
            ALTER TABLE `orders`
            MODIFY COLUMN `status` ENUM(
                'pending',
                'paid',
                'shipped',
                'completed',
                'cancelled'
            ) NOT NULL DEFAULT 'pending'
        ");

        // Hapus kolom yang ditambahkan
        $this->forge->dropColumn('orders', [
            'shipping_courier',
            'shipping_service',
            'shipping_cost',
            'payment_channel',
            'tracking_number',
            'paid_at',
            'shipped_at',
            'completed_at',
        ]);
    }
}
