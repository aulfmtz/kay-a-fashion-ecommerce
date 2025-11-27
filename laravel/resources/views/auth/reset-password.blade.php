<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Reset Password</title>
</head>
<body>
    <div class="login-container" style="margin-top: 50px;">
        <h2>Create New Password</h2>
        <p class="subtitle">Enter your new password below.</p>
        
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            
            <!-- Token Wajib (Hidden) -->
            <input type="hidden" name="token" value="{{ $token }}">

            @if ($errors->any())
                <div class="error-alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <input type="email" name="email" placeholder="E-mail" class="email-input" value="{{ $email ?? old('email') }}" required>
            
            <input type="password" name="password" placeholder="New Password" required>
            <input type="password" name="password_confirmation" placeholder="Confirm New Password" required>
            
            <button type="submit">Reset Password</button>
        </form>
    </div>
</body>
</html>