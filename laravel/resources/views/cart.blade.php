<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <title>My Cart - KAY-A</title>
</head>
<body>
@include('header')
<main class="cart-container">
    <h1>MY CART</h1>

    <div class="cart-header">
        <input type="checkbox" id="select-all-header" class="select-all">
        <label for="select-all-header">All</label>
    </div>

    <div class="cart-items-list">

        {{-- EMPTY STATE --}}
        @if(empty($products) || count($products) == 0)
            <p style="text-align:center; margin-top:50px; font-size:18px;">
                Nothing to see here
            </p>
        @else

        {{-- LOOP DATA CART --}}
        @foreach($products as $product)

        <!-- aull
        @php
            $itemQuantity = $cartMap[$product->productID]->quantity;
        @endphp -->

        <div class="cart-item">

            <input 
                type="checkbox" 
                class="item-checkbox"
                data-price="{{ $product->price }}"
            >

            <img src="{{ asset($product->image_url) }}" class="item-image">

            <div class="item-details">
                <h2 class="item-name">{{ $product->product_name }}</h2>
                <p class="item-price">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </p>
            </div>

            <div class="item-quantity">
                <form action="{{ route('cart.update', $product->productID) }}" method="POST">
                    @csrf
                    <button name="action" value="decrease" class="quantity-btn">-</button>
                    <span class="quantity-value">
                        {{ session('cart')[$product->productID]['quantity'] ?? 1 }}
                    </span>

                     <!-- aull
                    <span class="quantity-value">
                        {{ $itemQuantity }}
                    </span> -->
                    
                    <button name="action" value="increase" class="quantity-btn">+</button>
                </form>
            </div>

            <!-- aull
            <p class="item-total-price">
                Rp {{ number_format($product->price * (session('cart')[$product->productID]['quantity'] ?? 1), 0, ',', '.') }}
            </p> -->

            <p class="item-total-price">
                Rp {{ number_format($product->price * $itemQuantity, 0, ',', '.') }}
            </p>

            <form action="{{ route('cart.remove', $product->productID) }}" method="POST">
                @csrf
                <button class="delete-btn">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </form>

        </div>

        @endforeach
        @endif

    </div>
</main>

<footer class="checkout-footer hidden">
    <div class="checkout-content">
        <div class="select-all-footer">
            <input type="checkbox" id="select-all-footer" class="select-all">
            <label for="select-all-footer">All</label>
        </div>
        <div class="total-summary">
            <span id="item-count">0 Item(s)</span>
            <span id="total-price">Rp 0</span>
        </div>
        <a href="{{ route('checkout') }}" class="checkout-btn">Checkout</a>
    </div>
</footer>

<script src="{{ asset('js/cart.js') }}"></script>

</body>
</html>
