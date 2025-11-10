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
            <div class="wishlist-item">
                <img src="{{ asset('img/cart/gothic.jpg') }}" alt="GOTHIC STYLISH" class="item-image">
                <div class="item-details">
                    <h2 class="item-name">GOTHIC STYLISH</h2>
                    <select name="color" class="item-options"><option value="black">Black</option></select>
                </div>
                <p class="item-price">Rp 339.150</p>
                <div class="item-actions">
                    <a href="cart.html" class="action-btn" title="Add to Cart"><i class="fas fa-shopping-bag"></i></a>
                    <a href="#" class="action-btn remove-btn" title="Remove"><i class="fas fa-trash-alt"></i></a>
                </div>
            </div>
            <div class="wishlist-item">
                <img src="{{ asset('img/cart/watch.jpg') }}" alt="1980'S GOBERT WATCH" class="item-image">
                <div class="item-details">
                    <h2 class="item-name">1980'S GOBERT WATCH</h2>
                    <select name="color" class="item-options"><option value="black">Black</option></select>
                </div>
                <p class="item-price">Rp 201.540</p>
                <div class="item-actions">
                    <a href="cart.html" class="action-btn" title="Add to Cart"><i class="fas fa-shopping-bag"></i></a>
                    <a href="#" class="action-btn remove-btn" title="Remove"><i class="fas fa-trash-alt"></i></a>
                </div>
            </div>
            <div class="wishlist-item">
                <img src="{{ asset('img/cart/skirt.jpg') }}" alt="FLARE SKIRTSY" class="item-image">
                <div class="item-details">
                    <h2 class="item-name">FLARE SKIRTSY</h2>
                    <select name="color" class="item-options"><option value="black">Black</option></select>
                </div>
                <p class="item-price">Rp 178.990</p>
                <div class="item-actions">
                    <a href="cart.html" class="action-btn" title="Add to Cart"><i class="fas fa-shopping-bag"></i></a>
                    <a href="#" class="action-btn remove-btn" title="Remove"><i class="fas fa-trash-alt"></i></a>
                </div>
            </div>
            <div class="wishlist-item">
                <img src="{{ asset('img/women/black_kebaya.jpg') }}" alt="Black Elegan" class="item-image">
                <div class="item-details">
                    <h2 class="item-name">Black Elegan</h2>
                    <select name="color" class="item-options"><option value="black">Black</option></select>
                </div>
                <p class="item-price">Rp 439.999</p>
                <div class="item-actions">
                    <a href="cart.html" class="action-btn" title="Add to Cart"><i class="fas fa-shopping-bag"></i></a>
                    <a href="#" class="action-btn remove-btn" title="Remove"><i class="fas fa-trash-alt"></i></a>
                </div>
            </div>
        </div>
    </main>
    
    <script src="{{ asset('js/wishlist.js') }}"></script>

</body>
</html>