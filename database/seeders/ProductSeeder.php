<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();

        if ($categories->isEmpty()) {
            return;
        }

        $dummyProducts = [
            'Alat Bangunan' => [
                ['name' => 'Semen Gresik 40kg', 'price' => 55000, 'desc' => 'Semen Portland Komposit (PCC).'],
                ['name' => 'Bata Merah Press', 'price' => 800, 'desc' => 'Bata merah press super kuat dan presisi.'],
                ['name' => 'Cat Tembok Avian 5kg', 'price' => 125000, 'desc' => 'Cat tembok interior kualitas tinggi.'],
                ['name' => 'Paku Payung 1kg', 'price' => 25000, 'desc' => 'Paku payung untuk seng dan asbes.'],
            ],
            'Alat Listrik' => [
                ['name' => 'Kabel Eterna NYM 2x1.5 (50m)', 'price' => 350000, 'desc' => 'Kabel listrik berkualitas standar SNI.'],
                ['name' => 'Lampu LED Philips 10W', 'price' => 45000, 'desc' => 'Lampu hemat energi 10 Watt cahaya putih.'],
                ['name' => 'Stop Kontak Broco 4 Lubang', 'price' => 35000, 'desc' => 'Stop kontak tebal tahan panas.'],
                ['name' => 'Saklar Engkel Broco', 'price' => 15000, 'desc' => 'Saklar tunggal merk Broco.'],
            ],
            'Obat Pertanian' => [
                ['name' => 'Pupuk NPK Mutiara 16-16-16 1kg', 'price' => 20000, 'desc' => 'Pupuk penyubur tanaman serbaguna.'],
                ['name' => 'Insektisida Regent 50 SC 500ml', 'price' => 95000, 'desc' => 'Membasmi hama serangga pada tanaman.'],
                ['name' => 'Herbisida Roundup 1 Liter', 'price' => 85000, 'desc' => 'Pembasmi rumput liar ampuh.'],
                ['name' => 'Fungisida Antracol 70 WP 250gr', 'price' => 45000, 'desc' => 'Mencegah penyakit jamur pada tumbuhan.'],
            ]
        ];

        foreach ($categories as $category) {
            if (isset($dummyProducts[$category->name])) {
                foreach ($dummyProducts[$category->name] as $prod) {
                    Product::create([
                        'category_id' => $category->id,
                        'name' => $prod['name'],
                        'slug' => Str::slug($prod['name']),
                        'description' => $prod['desc'],
                        'price' => $prod['price'],
                    ]);
                }
            }
        }
    }
}
