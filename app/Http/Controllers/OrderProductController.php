<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use \Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
class OrderProductController extends Controller
{
    public function page_add_to_cart(): View
    {
        return view('cart');
    }
    public function invoice($orderId)
    {
        $data = Order::find($orderId)->first();
        if(!$data) return 'Order Not Found';
        $pdf = Pdf::loadView('payment-invoice', ['order' => $data]);
        return $pdf->download('invoice.pdf');
    }
}
