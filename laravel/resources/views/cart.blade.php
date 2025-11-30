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
    @if(session('error'))
        <div style="width: 100%; background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border: 1px solid #f5c6cb; border-radius: 5px; font-family: 'Montserrat', sans-serif; text-align: center;">
            {{ session('error') }}
        </div>
    @elseif(session('success'))
        <div style="width: 100%; background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border: 1px solid #c3e6cb; border-radius: 5px; font-family: 'Montserrat', sans-serif; text-align: center;">
            {{ session('success') }}
        </div>
        @endif
    <h1>MY CART</h1>

    <div class="cart-header">
        <input type="checkbox" id="select-all-header" class="select-all">
        <label for="select-all-header">All</label>
    </div>

    <div class="cart-items-list">

        {{-- EMPTY STATE --}}
        @if($products->isEmpty())
            <p style="text-align:center; margin-top:50px; font-size:18px;">
                Nothing to see here
            </p>
        @else

        {{-- LOOP DATA CART --}}
        @php $grandTotal = 0; @endphp
        @foreach($products as $product)

        @php
            // FIX 1: Ambil kuantitas dari cartMap yang dikirim Controller
            $itemQuantity = $cartMap[$product->productID]->quantity ?? 1;
            $itemSubtotal = $product->price * $itemQuantity;
            $grandTotal += $itemSubtotal;
        @endphp

        <div class="cart-item">

            <input 
                type="checkbox" 
                class="item-checkbox"
                data-price="{{ $product->price }}"
                data-product-id="{{ $product->productID }}"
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
                        {{ $itemQuantity }}
                    </span>
                    <button name="action" value="increase" class="quantity-btn">+</button>
                </form>
            </div>

            <p class="item-total-price">
                Rp {{ number_format($itemSubtotal, 0, ',', '.') }}
            </p>

            <form action="{{ route('cart.remove', $product->productID) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this item from Cart?');">
                @csrf
                <button class="delete-btn">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </form>

        </div>

        @endforeach
        @endif

    </div>
    
   {{-- FOOTER CHECKOUT (Hanya ditampilkan jika ada item) --}}
    @if(!$products->isEmpty())
    <footer class="checkout-footer">
        <div class="checkout-content">
            <div class="select-all-footer">
                <input type="checkbox" id="select-all-footer" class="select-all">
                <label for="select-all-footer">All</label>
            </div>
            <div class="total-summary">
                <span id="item-count">{{ count($products) }} Item(s)</span>
                <span id="total-price">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
            </div>

            <form id="checkout-form" action="{{ route('checkout') }}" method="GET">
                <input type="hidden" name="items" id="selected-items">
                <button type="submit" class="checkout-btn">Checkout</button>
            </form>
        </div>
    </footer>
    @endif

    
    <script src="{{ asset('js/cart.js') }}"></script>
</main>
</body>
</html>
