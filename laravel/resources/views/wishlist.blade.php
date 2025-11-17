<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/wishlist.css') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <title>My Wishlist - KAY-A</title>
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
                    <a href="{{ route('profile') }}" title="Profile"><i class="fas fa-user"></i></a>
                @else
                    <a href="{{ route('login') }}" title="Login"><i class="fas fa-user"></i></a>
                @endauth
                
                <a href="{{ route('wishlist') }}"><i class="fas fa-heart"></i></a>
                
                <a href="{{ route('cart') }}"><i class="fas fa-shopping-bag"></i></a>
            </div>
        </div>
    </header>

    <main class="wishlist-container">
        <h1>WISHLIST</h1>
        <div class="wishlist-items-list">
        @foreach($products as $product)
            <div class="wishlist-item">
                <img src="{{ asset($product->image_url) }}" class="item-image">

                <div class="item-details">
                    <h2 class="item-name">{{ $product->product_name }}</h2>
                </div>

                <p class="item-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                <div class="item-actions">

                    <form action="{{ route('cart.add', $product->productID) }}" method="POST">
                        @csrf
                        <button class="action-btn"><i class="fas fa-shopping-bag"></i></button>
                    </form>

                    <form action="{{ route('wishlist.toggle', $product->productID) }}" method="POST">
                            @csrf
                            <button type="submit" class="wishlist-btn">
                                @if(in_array($product->productID, $wishlist))
                                    <i class="fas fa-heart" style="color:red;font-size:22px;"></i>
                                @else
                                    <i class="far fa-heart" style="font-size:22px;"></i>
                                @endif
                            </button>
                        </form>

                </div>
            </div>
        @endforeach
    </div>
    </main>
    
    <script src="{{ asset('js/wishlist.js') }}"></script>

</body>
</html>