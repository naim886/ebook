<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\DownloadToken;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderApprovedMail;

class AdminController extends Controller
{
    public function approve($id)
    {
        $order = Order::findOrFail($id);
        if ($order->status === 'approved') {
            return response('Already approved', 200);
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

        // email customer with download link
        try {
            Mail::to($order->email)->send(new OrderApprovedMail($order, $download));
        } catch (\Exception $e) {
        }

        return response('Approved and emailed customer', 200);
    }
}
