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
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"> -->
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
        
        <form method="POST" action="{{ url('/login') }}" id="loginForm" novalidate>
            @csrf 
            @if ($errors->any())
                <div class="error-alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif
            
            @if (session('status'))
                <div class="success-alert">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <input type="email" id="email" name="email" placeholder="E-mail" class="email-input">
             <div class="password-container">
                <input type="password" id="password" name="password" placeholder="Password" required>
                <button type="button" class="toggle-password" data-target="password">
                    <i class="far fa-eye"></i>
                </button>
                <small id="password-feedback" class="feedback-message"></small>
            </div>
            
            <div class="login-options">
                <label class="remember-me">
                    <input type="checkbox" name="remember">
                    <span>Remember me</span>
                </label>
                
                <a href="{{ route('password.request') }}" class="forgot-link">Forgot Password?</a>
            </div>
            
            <button type="submit" id="login-button">Log in</button>
        </form>
        
        <p class="signup-link">Don't have an account? <a href="{{ route('signUp') }}">Sign Up here</a></p>
    </div>
    <script src="{{ asset('js/login.js') }}"></script>
</body>
</html>