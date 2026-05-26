<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Book;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewOrderMail;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'book_id' => 'required|exists:books,id',
            'phone' => 'required|string',
            'email' => 'required|email',
            'transaction_id' => 'required|string',
        ]);

        $order = Order::create([
            'book_id' => $data['book_id'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'transaction_id' => $data['transaction_id'],
            'status' => 'pending',
        ]);

        // notify admin
        try {
            $admin = config('mail.admin_email') ?: env('ADMIN_EMAIL');
            if ($admin) {
                Mail::to($admin)->send(new NewOrderMail($order));
            }
        } catch (\Exception $e) {
            // swallow mail exceptions for now
        }

        return redirect()->route('order.success');
    }

    public function success()
    {
        return view('order_success');
    }
}
