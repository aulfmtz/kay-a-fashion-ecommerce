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

<header>
    <div class="container">
        <div class="logo">
            <a href="{{ route('dashboard') }}">KAY-A</a>
        </div>
        <nav class="navigation">
            <ul>
                <li><a href="{{ route('women') }}">Women</a></li>
                <li><a href="{{ route('men') }}">Men</a></li>
                <li><a href="{{ route('accessories') }}">Accessories</a></li>
            </ul>
        </nav>
        <div class="icons">
            <a href="#"><i class="fas fa-search"></i></a>
            
            @auth 
                <a href="{{ route('profile') }}"><i class="fas fa-user"></i></a>
            @else
                <a href="{{ route('login') }}"><i class="fas fa-user"></i></a>
            @endauth
            
            <a href="{{ route('wishlist') }}"><i class="fas fa-heart"></i></a>
            <a href="{{ route('cart') }}"><i class="fas fa-shopping-bag"></i></a>
        </div>
    </div>
</header>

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
                    
                    <button name="action" value="increase" class="quantity-btn">+</button>
                </form>
            </div>

            <p class="item-total-price">
                Rp {{ number_format($product->price * (session('cart')[$product->productID]['quantity'] ?? 1), 0, ',', '.') }}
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
        <a href="#" class="checkout-btn">Checkout</a>
    </div>
</footer>

<script src="{{ asset('js/cart.js') }}"></script>

</body>
</html>
