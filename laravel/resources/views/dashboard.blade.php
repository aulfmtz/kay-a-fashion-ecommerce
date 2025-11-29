<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/category.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>KAY-A Fashion</title>
</head>
<body>
    @include('header')
    <main class="hero-section">
        <div class="hero-content">
            <h1>DECEMBER'S<br>COLLECTION</h1>
            <a href="#" class="cta-button">out now</a>
            <p>Effortless style for<br>every breeze</p>
        </div>
        <div class="hero-carousel">
            <div class="hero-carousel-container">
                <div class="hero-carousel-slide" style="background-image: url('{{ asset('img/cover/dashboard-cover-1.jpg') }}'); background-position: center 50%;"></div>
                <div class="hero-carousel-slide" style="background-image: url('{{ asset('img/cover/dashboard-cover.jpg') }}'); background-position: center 50%;"></div>
                <div class="hero-carousel-slide" style="background-image: url('{{ asset('img/cover/dashboard-cover-2.jpg') }}'); background-position: center 50%;"></div>
                <div class="hero-carousel-slide" style="background-image: url('{{ asset('img/cover/dashboard-cover-3.jpg') }}'); background-position: center 50%;"></div>
            </div>
        </div>
        <button class="hero-prev" onclick="changeSlide(-1)">&#10094;</button>
        <button class="hero-next" onclick="changeSlide(1)">&#10095;</button>
    </main>
    <section class="product-section">
        <div class="product-grid">
            @foreach($products as $product)
            <div class="product-card">
                <a href="{{ route('product.show', $product->productID) }}" class="product-link">
                    <img src="{{ asset($product->image_url) }}" alt="{{ $product->product_name }}">
                    <div class="product-info">
                        <div class="product-details">
                            <p class="product-name">{{ $product->product_name }}</p>
                            <p class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>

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
                </a>
            </div>
            @endforeach
        </div>
    </section>
    <script>
        let slideIndex = 0; 
        let slides;
        let carouselContainer;
        let slideInterval;
        
        document.addEventListener('DOMContentLoaded', () => {
            slides = document.querySelectorAll('.hero-carousel-slide');
            carouselContainer = document.querySelector('.hero-carousel-container');
            if (slides.length > 0) {
                updateCarousel();
                startAutoSlide();
            }
        });

        function updateCarousel() {
            const offset = -slideIndex * 100; 
            carouselContainer.style.transform = `translateX(${offset}%)`;
        }

        function startAutoSlide() {
            clearInterval(slideInterval); 
            slideInterval = setInterval(() => {
                slideIndex++;
                if (slideIndex >= slides.length) {
                    slideIndex = 0; 
                }
                updateCarousel();
            }, 5000);
        }
        
        function changeSlide(n) {
            startAutoSlide();
            
            slideIndex += n;
            
            if (slideIndex >= slides.length) {
                slideIndex = 0;
            } else if (slideIndex < 0) {
                slideIndex = slides.length - 1;
            }
            
            updateCarousel();
        }
    </script>
</body>
</html>