<?php

namespace App\Models;

use App\Enums\UserEnum;
use Auth;
use Illuminate\Database\Eloquent\Model;

class Books extends Model
{
    protected $fillable = [
        'title',
        'author',
        'description',
        'category_id',
        'price'
    ];
    protected $with =[];
    public function category()
    {
        return $this->belongsTo(Categories::class);
    }
    public function order()
    {
        return $this->hasMany(Order::class);
    }
    public function cart()
    {
        return $this->hasMany(Cart::class);
    }
}
