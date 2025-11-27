<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> <!--buat icon-->
    <title>Sign Up Page</title>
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

    <div class="signup-container">
        <h2>Sign Up</h2>
        <p class="subtitle">Please fill the information below:</p>
        
        <form method="POST" action="{{ url('/signup') }}">
            @csrf @if ($errors->any())
                <div style="color: red; margin-bottom: 10px;">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <input type="text" id="firstname" name="firstname" placeholder="First Name" class="firstname-input" required>
            <input type="text" id="lastname" name="lastname" placeholder="Last Name" class="lastname-input" required>
            <input type="email" id="email" name="email" placeholder="E-mail" class="email-input" required>

            <div class="password-container">
                <input type="password" id="password" name="password" placeholder="Password" required>
                <button type="button" class="toggle-password" data-target="password">
                    <i class="far fa-eye"></i>
                </button>
                <small id="password-feedback" class="feedback-message"></small>
            </div>
            <div class="password-container">
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" required>
                <button type="button" class="toggle-password" data-target="password_confirmation">
                    <i class="far fa-eye"></i>
                </button>
                <small id="confirm-feedback" class="feedback-message"></small>
            </div>

            <div class="input-group-custom">
                <input type="tel" id="phone" name="phone" placeholder="Phone" class="phone-input" value="{{ old('phone') }}" required>
                <small id="phone-feedback" class="feedback-message"></small>
            </div>
            <textarea id="address" name="address" placeholder="Address" class="address-input" rows="3" required>{{ old('address') }}</textarea>
            
            <button type="submit" id="signup-button">Sign Up</button>
        </form>
        
        <p class="login-link">Already have an account? <a href="{{ route('login') }}">Log In</a></p>
    </div>
    <script src="{{ asset('js/signUp.js') }}"></script>
</body>
</html>