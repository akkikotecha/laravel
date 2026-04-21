@extends('layouts.shop')

@section('title', 'Order Success - ShopGrids')

@section('content')
    <div class="maill-success-content section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3 col-md-10 offset-md-1 col-12">
                    <div class="inner-content text-center">
                        <i class="lni lni-thumbs-up" style="font-size: 100px; color: #0167F3;"></i>
                        <h2>Order Placed Successfully!</h2>
                        <p>Thank you for your purchase. Your order number is <strong>{{ $order->order_number }}</strong>.</p>
                        <p>We will contact you soon for confirmation.</p>
                        <div class="button">
                            <a href="{{ route('home') }}" class="btn">Back to Home</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
