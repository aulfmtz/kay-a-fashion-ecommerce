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
    @include('header')
    <main class="wishlist-container">
        <h1>WISHLIST</h1>
        
        {{-- Logika untuk menampilkan pesan jika wishlist kosong --}}
        @if($products->isEmpty())
            <p style="text-align:center; margin-top:50px; font-size:18px;">
                Nothing to see here
            </p>
        @else
            <div class="wishlist-items-list">
            
            @foreach($products as $product)
                <div class="wishlist-item">
                    <a href="{{ route('product.show', $product->productID) }}" class="product-link item-image-link">
                    <img src="{{ asset($product->image_url) }}" class="item-image">
                </a>

                <div class="item-details">
                    <a href="{{ route('product.show', $product->productID) }}" class="product-link">
                        <h2 class="item-name">{{ $product->product_name }}</h2>
                    </a>
                </div>

                    <p class="item-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                    <div class="item-actions">

                        <form action="{{ route('cart.add', $product->productID) }}" method="POST" onsubmit="return confirm('Add to Cart?');">
                            @csrf
                            <button class="action-btn"><i class="fas fa-shopping-bag"></i></button>
                        </form>

                        <form action="{{ route('wishlist.toggle', $product->productID) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this item from Wishlist?');">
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
        @endif {{-- Akhir dari kondisional if empty --}}
    </main>
    
    <script src="{{ asset('js/wishlist.js') }}"></script>

</body>
</html>