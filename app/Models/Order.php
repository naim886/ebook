<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['book_id','phone','email','transaction_id','status'];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
