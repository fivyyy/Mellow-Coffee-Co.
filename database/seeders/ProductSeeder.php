<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Сезонные напитки (1-3)
            [
                'id'          => 1,
                'name'        => 'Капучино клюквенный медок',
                'description' => 'Цветочные и фруктовые нотки, лёгкая кислинка',
                'price'       => 350,
                'image'       => 'cup.jpg',
            ],
            [
                'id'          => 2,
                'name'        => 'Раф трубочка с вареной сгущенкой',
                'description' => 'Насыщенный вкус с нотками карамели',
                'price'       => 320,
                'image'       => 'cup.jpg',
            ],
            [
                'id'          => 3,
                'name'        => 'Чай смородинка',
                'description' => 'Ягодный вкус с освежающими нотками',
                'price'       => 280,
                'image'       => 'cup.jpg',
            ],
            
            // Авторские напитки (4-6)
            [
                'id'          => 4,
                'name'        => 'Чай малина игра',
                'description' => 'Фруктовый чай с малиновым ароматом',
                'price'       => 290,
                'image'       => 'cup.jpg',
            ],
            [
                'id'          => 5,
                'name'        => 'Чай облепиха лимон мед',
                'description' => 'Освежающий чай с цитрусовыми нотками',
                'price'       => 310,
                'image'       => 'cup.jpg',
            ],
            [
                'id'          => 6,
                'name'        => 'Фруктовый взвар',
                'description' => 'Традиционный напиток из сухофруктов',
                'price'       => 300,
                'image'       => 'cup.jpg',
            ],
            
            // Классика (7-10)
            [
                'id'          => 7,
                'name'        => 'Раф Малина-кокос',
                'description' => 'Нежный раф с малиной и кокосом',
                'price'       => 340,
                'image'       => 'cup.jpg',
            ],
            [
                'id'          => 8,
                'name'        => 'Латте Банановое мороженое',
                'description' => 'Сладкий латте с банановым вкусом',
                'price'       => 360,
                'image'       => 'cup.jpg',
            ],
            [
                'id'          => 9,
                'name'        => 'Раф Птичье Молоко',
                'description' => 'Воздушный раф как десерт',
                'price'       => 350,
                'image'       => 'cup.jpg',
            ],
            [
                'id'          => 10,
                'name'        => 'Раф Фисташковый тарт',
                'description' => 'Изысканный раф с ореховым вкусом',
                'price'       => 370,
                'image'       => 'cup.jpg',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['id' => $product['id']], // Ищем по ID
                $product // Создаём или обновляем
            );
        }
    }
}
