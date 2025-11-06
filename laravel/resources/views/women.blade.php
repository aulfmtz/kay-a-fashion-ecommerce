<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/category.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
     <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> <!--buat icon-->
    <title>Women banner</title>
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
                
                <a href="{{ route('login') }}"><i class="fas fa-user"></i></a>
                
                <a href="{{ route('wishlist') }}"><i class="fas fa-heart"></i></a>
                
                <a href="{{ route('cart') }}"><i class="fas fa-shopping-bag"></i></a>
            </div>
        </div>
    </header>

    <!-- <main class="content-wrapper"> -->
        <section class="banner" 
            style="background-image: url('../img/cover/women-cover.JPG');
            background-position: center 30%;">
            <div class="banner-text-container">
                <div class="banner-text-left">
                    <h1>WOMEN'S<br>COLLECTION</h1>
                </div>
                <div class="banner-text-right">
                    <p>Effortless style<br>for every breeze</p>
                </div>
            </div>
        </section>

        <section class="product-section">
            <div class="product-grid">
                <div class="product-card">
                    <a href="#" class="product-link">
                    <img src="{{ asset('img/women/blue_sleeve _top.jpg') }}" alt="Dark Blue Sleeveless Top"> 
                    <div class="product-info">
                        <div class="product-details">
                            <p class="product-name">Sleeveless Top</p>
                            <p class="product-price">Rp 119.999</p>
                        </div>
                        <a href="#" class="wishlist-icon"><i class="far fa-heart"></i></a>
                    </div>
                </div>

                <div class="product-card">
                    <a href="#" class="product-link">
                    <img src="{{ asset('img/women/silk_pants.jpg') }}" alt="White Wrap Pants">
                    <div class="product-info">
                        <div class="product-details">
                            <p class="product-name">Wrap Pants</p>
                            <p class="product-price">Rp 229.150</p>
                        </div>
                        <a href="#" class="wishlist-icon"><i class="far fa-heart"></i></a>
                    </div>
                </div>

                <div class="product-card">
                    <a href="#" class="product-link">
                    <img src="{{ asset('img/women/pants_model.jpg') }}" alt="White Wide-Leg Trousers">
                    <div class="product-info">
                        <div class="product-details">
                            <p class="product-name">White Wide-Leg Trousers</p>
                            <p class="product-price">Rp 339.000</p>
                        </div>
                        <a href="#" class="wishlist-icon"><i class="far fa-heart"></i></a>
                    </div>
                </div>

                <div class="product-card">
                    <a href="#" class="product-link">
                    <img src="{{ asset('img/women/black_kebaya.jpg') }}" alt="Asymmetric Black Blazer">
                    <div class="product-info">
                        <div class="product-details">
                            <p class="product-name">Black Elegan</p>
                            <p class="product-price">Rp 779.999</p>
                        </div>
                        <a href="#" class="wishlist-icon"><i class="far fa-heart"></i></a>
                    </div>
                </div>

                <div class="product-card">
                    <a href="#" class="product-link">
                    <img src="{{ asset('img/women/jeans.jpg') }}" alt="Jeans">
                    <div class="product-info">
                        <div class="product-details">
                            <p class="product-name">Jeans</p>
                            <p class="product-price">Rp 229.899</p>
                        </div>
                        <a href="#" class="wishlist-icon"><i class="far fa-heart"></i></a>
                    </div>
                </div>

                <div class="product-card">
                    <a href="#" class="product-link">
                    <img src="{{ asset('img/women/cute.jpg') }}" alt="Cute">
                    <div class="product-info">
                        <div class="product-details">
                            <p class="product-name">Cute Shirt</p>
                            <p class="product-price">Rp 99.150</p>
                        </div>
                        <a href="#" class="wishlist-icon"><i class="far fa-heart"></i></a>
                    </div>
                </div>

                <div class="product-card">
                    <a href="#" class="product-link">
                    <img src="{{ asset('img/women/kemeja.JPG') }}" alt="White Shirt"> 
                    <div class="product-info">
                        <div class="product-details">
                            <p class="product-name">White Shirt</p>
                            <p class="product-price">Rp 89.999</p>
                        </div>
                        <a href="#" class="wishlist-icon"><i class="far fa-heart"></i></a>
                    </div>
                </div>

                <div class="product-card">
                    <a href="#" class="product-link">
                    <img src="{{ asset('img/women/blouse_coklat.jpg') }}" alt="Blouse">
                    <div class="product-info">
                        <div class="product-details">
                            <p class="product-name">Blouse</p>
                            <p class="product-price">Rp 119.150</p>
                        </div>
                        <a href="#" class="wishlist-icon"><i class="far fa-heart"></i></a>
                    </div>
                </div>
            </div>
        </section>
    <!-- </main> -->
</body>
</html>