<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CategoryMetaField;
use App\Models\Item;
use App\Models\ItemMetaFields;
use App\Models\ItemMetaValue;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create a test user
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        ItemMetaFields::create([
            'item_id' => 1,
            'category_meta_field_id' => 1,
            'value' => 'Red'
        ]);

        ItemMetaFields::create([
            'item_id' => 1,
            'category_meta_field_id' => 1,
            'value' => 'Green'
        ]);

        ItemMetaFields::create([
            'item_id' => 2,
            'category_meta_field_id' => 1,
            'value' => 'Red'
        ]);

           ItemMetaFields::create([
            'item_id' => 7,
            'category_meta_field_id' => 3,
            'value' => 'Red'
        ]);

            ItemMetaFields::create([
            'item_id' => 8,
            'category_meta_field_id' => 3,
            'value' => 'blue'
        ]);

        
        // 2. Create 3 categories
        // $categories = Category::factory(3)->create();

        // foreach ($categories as $category) {
        //     // 3. Create 3 meta fields for each category
        //     $metaFields = CategoryMetaField::factory(3)->create([
        //         'category_id' => $category->id
        //     ]);

        //     // 4. Create 3 items per category
        //     $items = Item::factory(3)->create([
        //         'category_id' => $category->id
        //     ]);

        //     foreach ($items as $item) {
        //         foreach ($metaFields as $metaField) {

        //             // Make sure value is a string
        //             $value = (string) fake()->randomElement([
        //                 fake()->word(),
        //                 fake()->numberBetween(1, 100),
        //                 fake()->colorName()
        //             ]);

        //             // Insert into item_meta_values table
        //             ItemMetaFields::create([
        //                 'item_id' => $item->id,
        //                 'category_meta_field_id' => $metaField->id,
        //                 'value' => $value
        //             ]);
        //         }
        //     }
        // }
    }
}