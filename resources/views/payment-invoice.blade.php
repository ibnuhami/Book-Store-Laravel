<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $order->id }}</title>
    <style>
        body { font-family: sans-serif; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; }
        .title { font-size: 28px; font-weight: bold; margin-bottom: 30px; }
        .details { margin-bottom: 20px; }
        .details div { margin-bottom: 5px; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="title">Invoice #{{ $order->id }}</div>

        <div class="details">
            <div><strong>Book:</strong> {{ $order->book->title }}</div>
            <div><strong>Quantity:</strong> {{ $order->quantity }}</div>
            <div><strong>Total:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
        </div>

        <div class="details">
            <div><strong>Payment Method:</strong> {{ ucfirst($order->payment_method) }}</div>
            <div><strong>Status:</strong> PAID </div>
            <div><strong>Date:</strong> {{ $order->updated_at->format('d M Y H:i') }}</div>
        </div>
    </div>
</body>
</html>
