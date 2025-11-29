<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Checkout - KAY-A</title>
</head>
<body>
    
    @include('header')
    
    <main class="checkout-container">
        
        {{-- BLOK NOTIFIKASI ERROR (TAMPILKAN JIKA ADA ERROR SESSION) --}}
        @if(session('error'))
            <div style="width: 100%; background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border: 1px solid #f5c6cb; border-radius: 5px; font-family: 'Montserrat', sans-serif;">
                {{ session('error') }}
            </div>
        @elseif(session('success'))
            <div style="width: 100%; background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border: 1px solid #c3e6cb; border-radius: 5px; font-family: 'Montserrat', sans-serif;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="width: 100%; background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border: 1px solid #f5c6cb; border-radius: 5px; font-family: 'Montserrat', sans-serif;">
                Silakan periksa kembali formulir Anda. Beberapa kolom wajib diisi atau tidak valid.
            </div>
        @endif
        {{-- END NOTIFIKASI --}}

        <form action="{{ route('checkout.place') }}" method="POST" style="display:contents;">
            @csrf
            
            <div class="checkout-left">
                <h1 class="page-title">Checkout</h1>

                <h2 class="section-title">Shipping Address</h2>
                <div class="form-group">
                    <label for="name">Recipient Name</label>
                    <input type="text" class="form-control" value="{{ $user->username }}" readonly style="background-color: #eee;">
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" class="form-control" value="{{ $user->phone }}" readonly style="background-color: #eee;">
                </div>
                <div class="form-group">
                    <label for="shipping_address">Address</label>
                    <textarea name="shipping_address" id="shipping_address" class="form-control" required>{{ old('shipping_address', $user->address) }}</textarea>
                    <small style="color:#777;">You can change the shipping address for this order.</small>
                    @error('shipping_address')
                        <div style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <h2 class="section-title">Delivery Method</h2>
                <div class="form-group">
                    <label for="courier">Select Courier</label>
                    <select name="courier" id="courier" class="form-control">
                        <option value="JNE" {{ old('courier') == 'JNE' ? 'selected' : '' }}>JNE (Rp 20.000)</option>
                        <option value="SiCepat" {{ old('courier') == 'SiCepat' ? 'selected' : '' }}>SiCepat (Rp 18.000)</option>
                        <option value="J&T" {{ old('courier') == 'J&T' ? 'selected' : '' }}>J&T (Rp 19.000)</option>
                    </select>
                    @error('courier')
                        <div style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <h2 class="section-title">Payment Method</h2>
                <div class="form-group">
                    <label for="payment_method">Select Payment</label>
                    <select name="payment_method" id="payment_method" class="form-control">
                        <option value="Transfer" {{ old('payment_method') == 'Transfer' ? 'selected' : '' }}>Bank Transfer (BCA/Mandiri)</option>
                        <option value="COD" {{ old('payment_method') == 'COD' ? 'selected' : '' }}>Cash On Delivery (COD)</option>
                        <option value="E-Wallet" {{ old('payment_method') == 'E-Wallet' ? 'selected' : '' }}>E-Wallet (Gopay/Ovo)</option>
                    </select>
                    @error('payment_method')
                        <div style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="checkout-right">
                <div class="order-summary-box">
                    <h2 class="section-title" style="margin-top:0;">Order Summary</h2>
                    
                    <div class="items-scroll" style="max-height: 300px; overflow-y: auto; margin-bottom: 20px;">
                        @foreach($itemsDetails as $item)
                        <div class="item-preview">
                            <img src="{{ asset($item['product']->image_url) }}" alt="{{ $item['product']->product_name }}">
                            <div class="item-info">
                                <h4>{{ $item['product']->product_name }}</h4>
                                <p>{{ $item['quantity'] }} x Rp {{ number_format($item['product']->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span>To be calculated</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span>Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                    </div>

                    <button type="submit" class="btn-place-order">Place Order</button>
                </div>
            </div>
        </form>
    </main>

</body>
</html>