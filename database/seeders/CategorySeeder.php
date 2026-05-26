<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Fiction', 'slug' => 'fiction', 'description' => 'Novels and short stories'],
            ['name' => 'Non-Fiction', 'slug' => 'non-fiction', 'description' => 'Educational and informative content'],
            ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Tech, programming, and coding books'],
            ['name' => 'Business', 'slug' => 'business', 'description' => 'Business and entrepreneurship'],
            ['name' => 'Self-Help', 'slug' => 'self-help', 'description' => 'Personal development and growth'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}
