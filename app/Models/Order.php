<?php

namespace App\Models;

use App\Enums\OrderEnum;
use App\Enums\PaymentEnum;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'order_books';
    protected $fillable = [
        'order_id',
        'user_id',
        'book_id',
        'quantity',
        'total_price',
        'payment_method',
        'payment_status',
        'order_status',
        'address',
        'phone',
        'email',
        'note',
    ];
    protected $casts = [
        'payment_status' => PaymentEnum::class,
        'order_status' => OrderEnum::class,
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function book()
    {
        return $this->belongsTo(Books::class);
    }

    // Repository
    public function approveOrder()
    {
        $this->update([
            'order_status' => OrderEnum::CONFIRMED->value,
        ]);
    }
    public function cancelOrder()
    {
        $this->update([
            'order_status' => OrderEnum::CANCELLED->value,
        ]);
    }
    public function paidOrder()
    {
        $this->update([
            'payment_status' => PaymentEnum::PAID->value,
        ]);
    }
}
