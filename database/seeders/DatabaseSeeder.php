<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'isol paul',
            'email' => 'isolpaul@gmail.com',
        ]);

    //     $categories = [
    //         'Technology',
    //         'Business',
    //         'Entertainment',
    //         'Health',
    //         'Sports',
    //         'Travel',
    //         'Food',
    //         'Fashion',
    //         'Beauty',
    //         'Lifestyle',
    //     ];
    //     foreach ($categories as $category) {
    //         Category::create([
    //             'name' => $category,
    //         ]);
    //     }

    //     Post::factory(100)->create();
    }
}
