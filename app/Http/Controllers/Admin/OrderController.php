<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\DownloadToken;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderApprovedMail;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('book')->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', compact('order'));
    }

    public function approve(Order $order)
    {
        if ($order->status === 'approved') {
            return back()->with('info', 'Already approved');
        }

        $token = Str::random(48);
        $download = DownloadToken::create([
            'order_id' => $order->id,
            'book_id' => $order->book_id,
            'token' => $token,
            'expires_at' => now()->addDays(7),
        ]);

        $order->status = 'approved';
        $order->save();

        try {
            Mail::to($order->email)->send(new OrderApprovedMail($order, $download));
        } catch (\Exception $e) {
        }

        return redirect()->route('admin.orders.index')->with('success', 'Order approved and customer notified');
    }

    public function reject(Order $order)
    {
        $order->status = 'rejected';
        $order->save();
        return redirect()->route('admin.orders.index')->with('success', 'Order rejected');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Order deleted');
    }
}
