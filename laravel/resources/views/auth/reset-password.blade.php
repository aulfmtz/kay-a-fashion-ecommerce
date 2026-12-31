<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Reset Password</title>
</head>
<body>
    <div class="login-container" style="margin-top: 50px;">
        <h2>Create New Password</h2>
        <p class="subtitle">Enter your new password below.</p>
        
        <form method="POST" action="{{ route('password.update') }}" id="resetForm">
            @csrf
            
            <input type="hidden" name="token" value="{{ $token }}">

            @if ($errors->any())
                <div class="error-alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <input type="email" name="email" placeholder="E-mail" class="email-input" value="{{ $email ?? old('email') }}" required readonly style="background-color: #f0f0f0;">
            
            <div class="password-container">
                <input type="password" id="password" name="password" placeholder="New Password" required>
                <button type="button" class="toggle-password" data-target="password">
                    <i class="far fa-eye"></i>
                </button>
                <small id="password-feedback" class="feedback-message"></small>
            </div>

            <div class="password-container">
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm New Password" required>
                <button type="button" class="toggle-password" data-target="password_confirmation">
                    <i class="far fa-eye"></i>
                </button>
                <small id="confirm-feedback" class="feedback-message"></small>
            </div>
            
            <button type="submit" id="reset-button">Reset Password</button>
        </form>
    </div>

    <script src="{{ asset('js/reset-password.js') }}"></script>
</body>
</html>