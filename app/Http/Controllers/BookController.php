<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;

class BookController extends Controller
{
    public function landing()
    {
        $categories = Category::with('books')->get();
        $featured = Book::latest()->take(6)->get();
        return view('landing', compact('categories','featured'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $books = $category->books()->paginate(12);
        return view('category', compact('category','books'));
    }

    public function show($id)
    {
        $book = Book::findOrFail($id);
        return view('book', compact('book'));
    }
}
