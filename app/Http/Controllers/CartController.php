<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class CartController extends Controller
{
    public function page_add_to_cart()
    {
        $carts = Cart::where('user_id', auth()->id())
            ->with(['user', 'book'])
            ->get();
        Log::info($carts);
        return view('livewire.cart');
    }
    public function delete_cart($id)
    {
        Cart::where('id', $id)->delete();
        return redirect()->back();
    }

}
