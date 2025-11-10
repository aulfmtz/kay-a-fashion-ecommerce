<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> <!--buat icon-->
    <title>LogIn Page</title>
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

    <div class="login-container">
        <h2>Log In</h2>
        <p class="subtitle">Enter your email and password to login</p>
        
        <form method="POST" action="{{ url('/login') }}">
            @csrf @if ($errors->any())
                <div style="color: red; margin-bottom: 10px;">
                    <ul>
                        <li>{{ $errors->first('email') }}</li>
                    </ul>
                </div>
            @endif

            <input type="email" id="email" name="email" placeholder="E-mail" class="email-input">
            <input type="password" id="password" name="password" placeholder="Password">
            
            <p id="message"></p>

            <div class="forgot-password">
                <a href="#">Forgot Password?</a>
            </div>
            
            <button type="submit">Log in</button>
        </form>
        
        <p class="signup-link">Don't have an account? <a href="{{ route('signUp') }}">Sign Up here</a></p>
    </div>
    <script src="{{ asset('js/login.js') }}"></script>
</body>
</html>