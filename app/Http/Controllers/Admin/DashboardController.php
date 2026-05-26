<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Book;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $pendingOrders = Order::where('status', 'pending')->count();
        $approvedOrders = Order::where('status', 'approved')->count();
        $books = Book::count();
        $categories = Category::count();

        return view('admin.dashboard', compact('pendingOrders', 'approvedOrders', 'books', 'categories'));
    }
}
