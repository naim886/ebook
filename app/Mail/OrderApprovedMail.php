<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;
use App\Models\DownloadToken;

class OrderApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $download;

    public function __construct(Order $order, DownloadToken $download)
    {
        $this->order = $order;
        $this->download = $download;
    }

    public function build()
    {
        return $this->subject('Your Ebook is Ready')->view('emails.order_approved');
    }
}
