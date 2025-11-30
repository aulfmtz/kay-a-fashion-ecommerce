{{-- resources/views/product-detail.blade.php (Self-Contained) --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="{{ asset('css/header.css') }}"> 
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <link rel="stylesheet" href="{{ asset('css/product-detail.css') }}">
    <title>{{ $product->product_name }} - KAY-A Fashion</title>
    
    <meta name="csrf-token" content="{{ csrf_token() }}"> 
</head>
<body>
    <div id="notification" style="
        position: fixed; 
        top: 20px; 
        right: 20px; 
        padding: 15px 25px; 
        background-color: #333; 
        color: white; 
        border-radius: 5px; 
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); 
        z-index: 1000; 
        display: none; 
        font-family: 'Montserrat', sans-serif;
    ">
        Produk ditambahkan ke Wishlist!
    </div>
    
    @include('header')
    <main>
        @if(session('error'))
            <div style="width: 100%; background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border: 1px solid #f5c6cb; border-radius: 5px; font-family: 'Montserrat', sans-serif; text-align: center;">
                {{ session('error') }}
            </div>
        @elseif(session('success'))
            <div style="width: 100%; background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border: 1px solid #c3e6cb; border-radius: 5px; font-family: 'Montserrat', sans-serif; text-align: center;">
                {{ session('success') }}
            </div>
        @endif
        {{-- KONTEN DETAIL PRODUK (Kode unik yang kita buat sebelumnya) --}}
        <div class="product-detail-container">
            <div class="product-image-section">
                <img src="{{ asset($product->image_url) }}" alt="{{ $product->product_name }}">
            </div>

            <div class="product-info-section">
                <p class="brand-name">KAY-A</p>
                <h1 class="product-title">{{ $product->product_name }}</h1>
                <p class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                <div class="product-description">
                    <p>{{ $product->description }}</p>
                    
                    <h3>Spesifikasi Produk:</h3>
                    <ul>
                        <li>Warna: {{ $product->color }}</li>
                        <li>Ukuran: {{ $product->size }}</li>
                        <li>Stok Tersedia: {{ $product->stock_quantity }} pcs</li>
                        
                        <li>Kategori: {{ $product->category_name }}</li>
                        @if($product->subCategory_name)
                            <li>Tipe: {{ $product->subCategory_name }}</li>
                        @endif
                    </ul>
                </div>

                <form action="{{ route('cart.add', $product->productID) }}" method="POST" class="add-to-cart-form" onsubmit="return confirm('Add to Cart?');">
                    @csrf
                    <div class="quantity-selector">
                        <button type="button" id="decreaseQty">-</button>
                        <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock_quantity }}" readonly>
                        <button type="button" id="increaseQty">+</button>
                    </div>

                    <div class="product-actions">
                        <button type="submit" class="add-to-cart-btn">Add To Cart</button>
                        <button type="button"
                                class="buy-now-btn"
                                data-product-id="{{ $product->productID }}"
                                data-buy-now-url="{{ route('product.buyNow', $product->productID) }}">
                            Buy Now
                        </button>
                        <button type="button" class="wishlist-icon-btn @if($isWishlisted ?? false) active @endif" data-product-id="{{ $product->productID}}">
                            <i class="fas fa-heart"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script src="{{ asset('js/product-detail.js') }}"></script>
</body>
</html>