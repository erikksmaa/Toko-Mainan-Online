<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'       => 'Admin Omah Nini',
                'email'      => 'admin@omahnini.com',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'phone'      => '081234567890',
                'address'    => 'Jl. Mainan No. 1, Yogyakarta',
                'role'       => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Budi Santoso',
                'email'      => 'budi@example.com',
                'password'   => password_hash('customer123', PASSWORD_DEFAULT),
                'phone'      => '081298765432',
                'address'    => 'Jl. Merdeka No. 10, Semarang',
                'role'       => 'customer',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Siti Aminah',
                'email'      => 'siti@example.com',
                'password'   => password_hash('customer123', PASSWORD_DEFAULT),
                'phone'      => '081355667788',
                'address'    => 'Jl. Pahlawan No. 5, Surabaya',
                'role'       => 'customer',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('users')->insertBatch($data);
    }
}
