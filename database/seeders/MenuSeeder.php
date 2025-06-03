<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Menambahkan data menu secara manual
        Menu::create([
            'name' => 'Americano',
            'description' => 'Minuman kopi hitam yang nikmat.',
            'price' => 15000,
        ]);

        Menu::create([
            'name' => 'Cappuccino',
            'description' => 'Kopi dengan susu dan busa lembut di atasnya.',
            'price' => 20000,
        ]);

        Menu::create([
            'name' => 'Caramel Latte',
            'description' => 'Kopi dengan rasa manis caramel yang menggoda.',
            'price' => 22000,
        ]);

        Menu::create([
            'name' => 'Butterscotch Latte',
            'description' => 'Kopi manis dengan rasa butterscotch yang lezat.',
            'price' => 22000,
        ]);

        Menu::create([
            'name' => 'Green Tea',
            'description' => 'Teh hijau yang segar dan menenangkan.',
            'price' => 27000,
        ]);

        Menu::create([
            'name' => 'Chocolate',
            'description' => 'Minuman cokelat yang creamy dan kaya rasa.',
            'price' => 25000,
        ]);

        Menu::create([
            'name' => 'Lychee Mojito',
            'description' => 'Minuman segar dengan rasa mojito dan lychee.',
            'price' => 20000,
        ]);

        Menu::create([
            'name' => 'Peach Mojito',
            'description' => 'Minuman segar dengan rasa mojito dan peach.',
            'price' => 20000,
        ]);

        Menu::create([
            'name' => 'Mineral Water',
            'description' => 'Air mineral untuk melepas dahaga.',
            'price' => 10000,
        ]);

        Menu::create([
            'name' => 'French Fries',
            'description' => 'Kentang goreng renyah dengan bumbu gurih.',
            'price' => 22000,
        ]);

        Menu::create([
            'name' => 'Potato Wedges',
            'description' => 'Kentang wedges yang empuk dan renyah.',
            'price' => 22000,
        ]);

        Menu::create([
            'name' => 'Onion Ring',
            'description' => 'Onion ring gurih dan renyah.',
            'price' => 22000,
        ]);

        Menu::create([
            'name' => 'Corn Ribs',
            'description' => 'Jagung panggang dengan rasa bumbu khas.',
            'price' => 22000,
        ]);
    }
}
