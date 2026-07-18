<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'user_id'      => 2,
                'name'         => 'Budi Santoso',
                'message'      => 'Mainan yang saya beli untuk anak sangat berkualitas! Pengiriman cepat dan packing aman. Anak saya sangat senang dengan boneka teddy bearnya. Terima kasih Omah Nini!',
                'rating'       => 5,
                'is_published' => 1,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'      => 3,
                'name'         => 'Siti Aminah',
                'message'      => 'Puzzle edukasi yang saya beli membantu anak saya belajar huruf dengan cara yang menyenangkan. Kualitas bahan sangat bagus dan aman untuk anak. Recommended!',
                'rating'       => 5,
                'is_published' => 1,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'      => null,
                'name'         => 'Dewi Kartika',
                'message'      => 'Pelayanan ramah dan responsif. Produk sesuai dengan gambar. Harga juga sangat terjangkau untuk kualitas sebagus ini. Pasti belanja lagi!',
                'rating'       => 4,
                'is_published' => 1,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'      => null,
                'name'         => 'Andi Prasetyo',
                'message'      => 'Lego set yang saya beli lengkap dan sesuai deskripsi. Anak saya betah main berjam-jam. Toko ini memang spesialis mainan terbaik!',
                'rating'       => 5,
                'is_published' => 1,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('testimonials')->insertBatch($data);
    }
}
