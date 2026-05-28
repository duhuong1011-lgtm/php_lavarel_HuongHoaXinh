<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FixProductImagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $images = [
            'https://images.unsplash.com/photo-1520763185298-1b434c919abe?w=400',
            'https://images.unsplash.com/photo-1490191613261-57f9e8f1c10c?w=400',
            'https://images.unsplash.com/photo-1618183479302-1461b3d4b89c?w=400',
            'https://images.unsplash.com/photo-1563241527-3004b6ba30d9?w=400',
            'https://images.unsplash.com/photo-1589985643662-a8a82ad24430?w=400',
            'https://images.unsplash.com/photo-1511379938547-c1f69b13d835?w=400',
            'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=400',
            'https://images.unsplash.com/photo-1518895949257-7621c3c786d7?w=400',
            'https://images.unsplash.com/photo-1599599810694-51ef90d7d0c3?w=400',
            'https://images.unsplash.com/photo-1582618508506-46d519803212?w=400',
            'https://images.unsplash.com/photo-1561181286-d3fee7d55364?w=400',
            'https://images.unsplash.com/photo-1609921212029-42af08cf3f09?w=400',
            'https://images.unsplash.com/photo-1497470220511-5f481b4b3fb0?w=400',
            'https://images.unsplash.com/photo-1497302347632-9040b3ea187f?w=400',
            'https://images.unsplash.com/photo-1506107410467-7ccbb5f87f31?w=400',
            'https://images.unsplash.com/photo-1486456409687-8a2d25d1ee86?w=400',
            'https://images.unsplash.com/photo-1490818387583-1baba5e638af?w=400',
            'https://images.unsplash.com/photo-1511988617509-a57c8a288659?w=400',
            'https://images.unsplash.com/photo-1515171939435-9242c5f1f5dd?w=400',
            'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=400',
        ];

        Product::where('category_id', 1)
            ->orderBy('id')
            ->get()
            ->each(fn (Product $product, int $index) => $product->update([
                'image' => $images[$index] ?? $images[array_rand($images)],
            ]));
    }
}
