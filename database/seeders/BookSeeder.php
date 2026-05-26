<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;

class BookSeeder extends Seeder
{
    public function run()
    {
        $fiction = Category::where('slug', 'fiction')->first();
        $nonFiction = Category::where('slug', 'non-fiction')->first();
        $tech = Category::where('slug', 'technology')->first();
        $business = Category::where('slug', 'business')->first();
        $selfHelp = Category::where('slug', 'self-help')->first();

        $books = [
            ['title' => 'The Art of Programming', 'slug' => 'art-of-programming', 'description' => 'Master the fundamentals of clean code and design patterns.', 'price' => 9.99, 'category_id' => $tech->id],
            ['title' => 'Laravel for Beginners', 'slug' => 'laravel-beginners', 'description' => 'Learn Laravel framework from scratch with practical examples.', 'price' => 14.99, 'category_id' => $tech->id],
            ['title' => 'The Lean Startup', 'slug' => 'lean-startup', 'description' => 'How today\'s entrepreneurs use continuous innovation to build successful businesses.', 'price' => 12.99, 'category_id' => $business->id],
            ['title' => 'Atomic Habits', 'slug' => 'atomic-habits', 'description' => 'Tiny changes, remarkable results. Build better habits.', 'price' => 11.99, 'category_id' => $selfHelp->id],
            ['title' => 'The Great Gatsby', 'slug' => 'great-gatsby', 'description' => 'A timeless classic of American literature.', 'price' => 8.99, 'category_id' => $fiction->id],
            ['title' => 'A Brief History of Time', 'slug' => 'brief-history-time', 'description' => 'From the Big Bang to Black Holes by Stephen Hawking.', 'price' => 10.99, 'category_id' => $nonFiction->id],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
