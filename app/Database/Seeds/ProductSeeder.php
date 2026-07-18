<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            ['category_id' => 1, 'name' => 'Boneka Teddy Bear Besar',      'slug' => 'boneka-teddy-bear-besar',      'description' => 'Boneka teddy bear besar super lembut, cocok untuk hadiah anak-anak. Bahan premium anti alergi.', 'price' => 185000, 'stock' => 25, 'is_featured' => 1],
            ['category_id' => 1, 'name' => 'Boneka Unicorn Pink',          'slug' => 'boneka-unicorn-pink',          'description' => 'Boneka unicorn berwarna pink pastel yang menggemaskan. Ukuran 40cm.', 'price' => 125000, 'stock' => 30, 'is_featured' => 1],
            ['category_id' => 2, 'name' => 'Balok Kayu Alfabet',            'slug' => 'balok-kayu-alfabet',            'description' => 'Set 26 balok kayu dengan huruf alfabet dan gambar. Melatih motorik dan pengenalan huruf.', 'price' => 95000,  'stock' => 40, 'is_featured' => 1],
            ['category_id' => 2, 'name' => 'Busy Board Montessori',        'slug' => 'busy-board-montessori',        'description' => 'Papan aktivitas Montessori untuk melatih keterampilan motorik halus anak usia 1-4 tahun.', 'price' => 250000, 'stock' => 15, 'is_featured' => 1],
            ['category_id' => 3, 'name' => 'Puzzle Peta Indonesia 100pcs', 'slug' => 'puzzle-peta-indonesia-100pcs', 'description' => 'Puzzle peta Indonesia dengan 100 keping. Belajar geografi sambil bermain.', 'price' => 75000,  'stock' => 50, 'is_featured' => 0],
            ['category_id' => 3, 'name' => 'Puzzle 3D Kayu Dinosaurus',    'slug' => 'puzzle-3d-kayu-dinosaurus',    'description' => 'Puzzle 3 dimensi berbentuk dinosaurus. Bahan kayu berkualitas.', 'price' => 85000,  'stock' => 35, 'is_featured' => 1],
            ['category_id' => 4, 'name' => 'Robot Transformer Optimus',    'slug' => 'robot-transformer-optimus',    'description' => 'Action figure Transformer Optimus Prime. Bisa diubah bentuk dari robot ke truk.', 'price' => 320000, 'stock' => 20, 'is_featured' => 1],
            ['category_id' => 4, 'name' => 'Figur Superhero Set 5pcs',     'slug' => 'figur-superhero-set-5pcs',     'description' => 'Set 5 figur superhero populer. Tinggi 15cm per figur. Bahan PVC berkualitas.', 'price' => 175000, 'stock' => 18, 'is_featured' => 0],
            ['category_id' => 5, 'name' => 'Sepeda Roda Tiga Anak',        'slug' => 'sepeda-roda-tiga-anak',        'description' => 'Sepeda roda tiga untuk anak usia 2-5 tahun. Warna cerah dengan bel lucu.', 'price' => 450000, 'stock' => 10, 'is_featured' => 1],
            ['category_id' => 5, 'name' => 'Bola Dunia Anak',              'slug' => 'bola-dunia-anak',              'description' => 'Bola sepak ukuran anak-anak dengan desain warna-warni menarik.', 'price' => 65000,  'stock' => 60, 'is_featured' => 0],
            ['category_id' => 6, 'name' => 'Set Lego City Pemadam',        'slug' => 'set-lego-city-pemadam',        'description' => 'Set blok bangunan tema pemadam kebakaran. 250 keping dengan figur mini.', 'price' => 285000, 'stock' => 22, 'is_featured' => 1],
            ['category_id' => 6, 'name' => 'Brick Rumah Impian 500pcs',    'slug' => 'brick-rumah-impian-500pcs',    'description' => 'Set brick premium 500 keping untuk membangun rumah impian. Kompatibel dengan merk lain.', 'price' => 350000, 'stock' => 12, 'is_featured' => 0],
        ];

        foreach ($products as $product) {
            $product['created_at'] = date('Y-m-d H:i:s');
            $product['updated_at'] = date('Y-m-d H:i:s');
            $this->db->table('products')->insert($product);
        }
    }
}
