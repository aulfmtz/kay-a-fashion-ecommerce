<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    <title>Forgot Password</title>
</head>
<body>
    <div class="login-container" style="margin-top: 100px;">
        <h2>Reset Password</h2>
        <p class="subtitle">Enter your email to receive reset link.</p>
        
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            
            @if (session('status'))
                <div class="success-alert">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="error-alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <input type="email" name="email" placeholder="E-mail" class="email-input" required>
            
            <button type="submit">Send Reset Link</button>
        </form>
        
        <p class="login-link"><a href="{{ route('login') }}">Back to Login</a></p>
    </div>
</body>
</html>