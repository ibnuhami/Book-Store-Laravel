@extends('layouts.basic')
@section('content')
    <div class="container mt-5">
        <h2>Shopping Cart</h2>

        @if($carts->isEmpty())
            <div class="alert alert-info">
                Your cart is empty. <a href="/" class="alert-link">Continue shopping</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($carts as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ms-3">
                                            <h6 class="mb-0">{{ $item->book->title }}</h6>
                                            <small class="text-muted">{{ $item->book->author }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>IDR {{ number_format($item->book->price, 0, ',', '.') }}</td>
                                <td>
                                    <input type="number" class="form-control form-control-sm" style="width: 70px"
                                           value="{{ $item->quantity }}" min="1">
                                </td>
                                <td>IDR {{ number_format($item->total_price, 0, ',', '.') }}</td>
                                <td>
                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Remove
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Total:</strong></td>
                            <td><strong>IDR {{ number_format($carts->sum('total_price'), 0, ',', '.') }}</strong></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <a href="/" class="btn btn-secondary me-2">Continue Shopping</a>
                <a href="{{ route('checkout') }}" class="btn btn-primary">Proceed to Checkout</a>
            </div>
        @endif
    </div>
@endsection
