<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cart extends Model
{
    protected $table='cart';
    protected $fillable = [
        'book_id',
        'user_id',
        'total_price',
        'status',
        'quantity'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'book_id', 'id');
    }
    public function book(): BelongsTo
    {
        return $this->belongsTo(Books::class, 'book_id', 'id');
    }
}
