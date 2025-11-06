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
    <title>Accessories Banner</title>
</head>
<body>
    <<header>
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
            style="background-image: url('../img/cover/accecories-cover.JPG');
            background-position: center 50%;">
            <div class="banner-text-container">
                <div class="banner-text-left">
                    <h1>ACCESSORIES'S<br>COLLECTION</h1>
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
                    <img src="{{ asset('img/accessories/clover-braceket.JPG') }}" alt="Clover Bracelet">
                    <div class="product-info">
                        <div class="product-details">
                            <p class="product-name">Clover Bracelet</p>
                            <p class="product-price">Rp 339.150</p>
                        </div>
                        <a href="#" class="wishlist-icon"><i class="far fa-heart"></i></a>
                    </div>
                </div>

                <div class="product-card">
                    <a href="#" class="product-link"> 
                    <img src="{{ asset('img/accessories/flower-earrings.JPG') }}" alt="Flower Earrings">
                    <div class="product-info">
                        <div class="product-details">
                            <p class="product-name">Flower Earrings</p>
                            <p class="product-price">Rp 99.150</p>
                        </div>
                        <a href="#" class="wishlist-icon"><i class="far fa-heart"></i></a>
                    </div>
                </div>

                <div class="product-card">
                    <a href="#" class="product-link">
                    <img src="{{ asset('img/accessories/gold-belt.JPG') }}" alt="Gold Belt">
                    <div class="product-info">
                        <div class="product-details">
                            <p class="product-name">Gold Belt</p>
                            <p class="product-price">Rp 119.000</p>
                        </div>
                        <a href="#" class="wishlist-icon"><i class="far fa-heart"></i></a>
                    </div>
                </div>

                <div class="product-card">
                    <a href="#" class="product-link">
                    <img src="{{ asset('img/accessories/glasses.JPG') }}" alt="glasses">
                    <div class="product-info">
                        <div class="product-details">
                            <p class="product-name">Glasses</p>
                            <p class="product-price">Rp 449.150</p>
                        </div>
                        <a href="#" class="wishlist-icon"><i class="far fa-heart"></i></a>
                    </div>
                </div>

                <div class="product-card">
                    <a href="#" class="product-link">
                    <img src="{{ asset('img/accessories/vintage-watch.JPG') }}" alt="Vintage Watch">
                    <div class="product-info">
                        <div class="product-details">
                            <p class="product-name">Watch</p>
                            <p class="product-price">Rp 669.000</p>
                        </div>
                        <a href="#" class="wishlist-icon"><i class="far fa-heart"></i></a>
                    </div>
                </div>

                <div class="product-card">
                    <a href="#" class="product-link">
                    <img src="{{ asset('img/accessories/model-glasses.JPG') }}" alt="Glasses Model">
                    <div class="product-info">
                        <div class="product-details">
                            <p class="product-name">Glasses V2</p>
                            <p class="product-price">Rp 339.150</p>
                        </div>
                        <a href="#" class="wishlist-icon"><i class="far fa-heart"></i></a>
                    </div>
                </div>

                <div class="product-card">
                    <a href="#" class="product-link">
                    <img src="{{ asset('img/accessories/miu-glasses.JPG') }}" alt="Miu Glasses">
                    <div class="product-info">
                        <div class="product-details">
                            <p class="product-name">Miu Glasses</p>
                            <p class="product-price">Rp 779.100</p>
                        </div>
                        <a href="#" class="wishlist-icon"><i class="far fa-heart"></i></a>
                    </div>
                </div>

                <div class="product-card">
                    <a href="#" class="product-link">
                    <img src="{{ asset('img/accessories/white-handbag.JPG') }}" alt="White Hand Bag">
                    <div class="product-info">
                        <div class="product-details">
                            <p class="product-name">Hand Bag</p>
                            <p class="product-price">Rp 339.150</p>
                        </div>
                        <a href="#" class="wishlist-icon"><i class="far fa-heart"></i></a>
                    </div>
                </div>
            </div>
        </section>
    <!-- </main> -->
</body>
</html>