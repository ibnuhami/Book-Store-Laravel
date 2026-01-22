@extends('layouts.basic')
@section('content')
    <div class="container my-5">
        <div class="row">
            <div class="col-md-12">
                <h1>Welcome to MyBookStore</h1>
                <p>MyBookStore is a simple online bookstore where you can buy your favorite books.</p>
            </div>
        </div>
    </div>

    <div class="mx-5">
        @foreach ($books as $book)
            <div class="card" style="width: 18rem; mx-5">
                {{-- <img src="..." class="card-img-top" alt="..."> --}}
                <div class="card-body">
                    <h5 class="card-title"> {{ $book->title }} </h5>
                    <p class="card-text"> {{ $book->author }} </p>
                    <p class="card-text"> {{ $book->description }} </p>
                    <a href="#" class="btn btn-secondary">Add To Cart</a>
                    <a href="#" class="btn btn-primary">Buy Now</a>
                </div>
            </div>
        @endforeach
    </div>
@endsection
