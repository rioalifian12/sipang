<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'nip' => '193040057',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        User::factory(10)->create();

        $laptopCat  = Category::factory()->create(['category_name' => 'Laptop', 'category_code' => 'LAP']);
        $cameraCat  = Category::factory()->create(['category_name' => 'Camera', 'category_code' => 'CAM']);
        $printerCat = Category::factory()->create(['category_name' => 'Printer', 'category_code' => 'PRN']);

        $listOfItems = [
            // Kelompok Laptop
            ['category_id' => $laptopCat->id, 'brand' => 'Asus', 'item_name' => 'Asus Vivobook 14', 'item_code' => $laptopCat->category_code],
            ['category_id' => $laptopCat->id, 'brand' => 'Apple', 'item_name' => 'MacBook Air M2', 'item_code' => $laptopCat->category_code],
            ['category_id' => $laptopCat->id, 'brand' => 'Lenovo', 'item_name' => 'ThinkPad L13', 'item_code' => $laptopCat->category_code],
            ['category_id' => $laptopCat->id, 'brand' => 'Asus', 'item_name' => 'Asus ROG Zephyrus', 'item_code' => $laptopCat->category_code],

            // Kelompok Kamera
            ['category_id' => $cameraCat->id, 'brand' => 'Canon', 'item_name' => 'Canon EOS R5', 'item_code' => $cameraCat->category_code],
            ['category_id' => $cameraCat->id, 'brand' => 'Sony', 'item_name' => 'Sony Alpha 7 IV', 'item_code' => $cameraCat->category_code],
            ['category_id' => $cameraCat->id, 'brand' => 'Fujifilm', 'item_name' => 'Fujifilm X-T5', 'item_code' => $cameraCat->category_code],

            // Kelompok Printer
            ['category_id' => $printerCat->id, 'brand' => 'Epson', 'item_name' => 'Epson L3210', 'item_code' => $printerCat->category_code],
            ['category_id' => $printerCat->id, 'brand' => 'HP', 'item_name' => 'HP Laserjet Pro', 'item_code' => $printerCat->category_code],
            ['category_id' => $printerCat->id, 'brand' => 'Canon', 'item_name' => 'Canon Pixma G2020', 'item_code' => $printerCat->category_code],
        ];

        $year = date('Y');

        foreach ($listOfItems as $itemData) {
            $randomNumber = fake()->unique()->numberBetween(1, 99999);

            $formattedRandom = str_pad($randomNumber, 5, '0', STR_PAD_LEFT);

            $itemCode = $itemData['item_code'] . '-' . $year . '-' . $formattedRandom;

            Item::factory()->create([
                'category_id' => $itemData['category_id'],
                'brand' => $itemData['brand'],
                'item_name' => $itemData['item_name'],
                'item_code' => $itemCode,
            ]);
        }
    }
}
