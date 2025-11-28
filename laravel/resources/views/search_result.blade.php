<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/category.css') }}">
    {{-- Tambahkan link font/icon yang diperlukan --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <title>Search Results</title>
</head>
<body>
    @include('header')
    
    <main class="product-section">
        <h1>Search Results for: "{{ $keyword ?? '' }}"</h1>

        @if($products->isEmpty())
            <p>No products found for "{{ $keyword }}".</p>
        @else
            <div class="product-grid">
                {{-- Loop produk dari database --}}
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
                                    {{-- Menggunakan helper 'in_array' dari ProductController --}}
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
        @endif
    </main>
</body>
</html>