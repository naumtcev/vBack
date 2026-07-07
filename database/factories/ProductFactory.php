<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $colors = ['белый', 'черный', 'зеленый', 'синий'];
        $imageUrls =['https://www.virage24.ru/thumbs/uploads/Xw5AlKQuoyksDZAnXI9qPtaB9zXwoXodb6a6mXAi.jpg',
        'https://www.virage24.ru/thumbs/uploads/DRFpxJh3LyisYt0djZpI6VXeVtsBDgauwgfgIkXW.jpg',
        'https://www.virage24.ru/thumbs/uploads/HgDZo12B7yimt4BIjyeAbZWAZ5JupyWtGZFMGNRD.jpg',
        'https://www.virage24.ru/thumbs/uploads/LG9IIzQ9vL8T6UvfrLmuNWmwM9WxT05g2traXaBB.jpg',
        'https://www.virage24.ru/thumbs/uploads/t2WnCN8XLbh0XCgXZL46BowwogoxWlkNzCJVghNu.jpg',
        'https://www.virage24.ru/thumbs/uploads/1fgohvO7imudD7xQjqW5uAakDoi3slhtJhHgZGyk.jpg',
        'https://www.virage24.ru/thumbs/uploads/P8sV1NIsF0lJpFmFii26iiFnxlUQ10DKLrHEoG2W.jpg',
        'https://www.virage24.ru/thumbs/uploads/CsLBbsa32nHgXJwNNsVEWT56YqlnYlfVLnthiaAe.jpg',
        'https://www.virage24.ru/thumbs/uploads/eHxYGIWNMrTNExvNqFeGZ29CNbsnktRqR0gqJ6Pr.jpg',
        'https://www.virage24.ru/thumbs/uploads/vf6cBcjgh0FCJRiFTkky9Krh7HSyb0Lpr8jTf77m.jpg',
        'https://www.virage24.ru/thumbs/uploads/0ypXxRm5z4YDRpL8VS8WVHX9tC2xH1cIGEtUsCUN.jpg',
        'https://www.virage24.ru/thumbs/uploads/XRgKbThltTKAmyhtbDbs8PLGzSeuy2axEAcyygsO.jpg',
        'https://www.virage24.ru/thumbs/uploads/wfXriKOFgoCCr5ACgHK2HsnlXwIwJVaK56JkESJn.jpg',
        'https://www.virage24.ru/thumbs/uploads/Kqdt9FMTf7ifAe03jGYg9JoLXM9NtZnwY6Tgj45k.jpg',
        'https://www.virage24.ru/thumbs/uploads/JJdgDjtmnj71aG2pJwvKOHLCb2zdL0o0T2zgBvYP.jpg',
        'https://www.virage24.ru/thumbs/uploads/YfuSYm6ULbgD0RIcqP1iaBkdNc7YAYNDxyLEhjJo.jpg',
        'https://www.virage24.ru/thumbs/uploads/xLzipVW4wBQRv19gUbGPnennv1cUbIy595XmBgWp.jpg',
        'https://www.virage24.ru/thumbs/uploads/5G0hGAyceWCbUfhyMXTOIh69u4xgiI7otAPo9h1q.jpg',
        'https://www.virage24.ru/thumbs/uploads/Vim8yamg05WBLDAFLwJXnyyNd3amaACw441B6XNy.jpg',
        'https://www.virage24.ru/thumbs/uploads/Fnlwa2k1iBOVQMsuN050SNntdpYs0cTyaydF2guM.jpg'
        ];

        return  [
            'title' => fake()->sentence(3),
            'slug'=> fake()->slug(),
            'description' => fake()->paragraph(2),
            'price' => fake()->numberBetween(100, 999),
            'quantity' => fake()->numberBetween(100, 999),
            'color' => fake()->randomElement($colors),
            'imageSrc' => fake()->randomElement($imageUrls),
            'created_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
