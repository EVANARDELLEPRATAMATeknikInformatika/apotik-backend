<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Medicine;

class MedicineSeeder extends Seeder {
    public function run(): void {
        $products = [
            [
                'name' => 'Madu Hutan Murni',
                'category' => 'Imunitas',
                'image_url' => 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?q=80&w=500&auto=format&fit=crop',
                'price' => 185000,
                'stock' => 45,
                'description' => 'Madu murni alami hasil panen dari hutan belantara, kaya akan antioksidan, enzim alami, dan nutrisi tinggi untuk menjaga stamina dan imunitas tubuh.'
            ],
            [
                'name' => 'Curcumin Platinum Extract',
                'category' => 'Pencernaan',
                'image_url' => 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?q=80&w=500&auto=format&fit=crop',
                'price' => 245000,
                'stock' => 20,
                'description' => 'Ekstrak kunyit terkonsentrasi tinggi khusus untuk mengatasi peradangan, menjaga kesehatan lambung, sistem pencernaan, dan fungsi hati.'
            ],
            [
                'name' => 'Ginseng Core Booster',
                'category' => 'Vitalitas',
                'image_url' => 'https://images.unsplash.com/photo-1563483783225-bc24df99ec42?q=80&w=500&auto=format&fit=crop',
                'price' => 420000,
                'stock' => 15,
                'description' => 'Ginseng Merah pilihan dari akar terbaik untuk memulihkan energi kronis, meningkatkan fokus pikiran, dan memperlancar sirkulasi darah tubuh.'
            ],
            [
                'name' => 'Deep Sleep Elixir',
                'category' => 'Kesehatan',
                'image_url' => 'https://images.unsplash.com/photo-1607613009820-a29f7bb81c04?q=80&w=500&auto=format&fit=crop',
                'price' => 195000,
                'stock' => 30,
                'description' => 'Formulasi minyak herbal aromatik dan ekstrak akar valerian untuk merelaksasi sistem saraf saraf, membantu tidur lebih nyenyak dan mengatasi insomnia.'
            ]
        ];

        foreach ($products as $product) {
            Medicine::create($product);
        }
    }
}