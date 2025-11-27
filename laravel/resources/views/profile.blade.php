<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <title>Profile</title>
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

    <main>
        <div class="profile-wrapper">
            <h1 class="page-title">Profile</h1>

            <div class="profile-sidebar">
                <div class="user-summary-box">
                    <i class="far fa-user user-icon-large"></i> <!-- Ikon User Besar -->
                    <div class="user-info">
                        <h3>{{ Auth::user()->username }}</h3>
                        <p>{{ Auth::user()->email }}</p>
                    </div>
                </div>

                <ul class="profile-menu">
                    <li class="active"><a href="#">Account Information</a></li>
                    <li><a href="#">Address</a></li>
                    <li><a href="#">My Order</a></li>
                    <li><a href="#">Purchase History</a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" id="logout-form">
                            @csrf
                            <button type="submit">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>

            <!-- BAGIAN KANAN: ISI KONTEN -->
            <div class="profile-content">
                <h2 class="section-title">Account Information</h2>

                <div class="info-display-group">
                    <!-- Menampilkan Data dari Database -->
                    
                    <!-- Username -->
                    <div class="info-box">
                        {{ Auth::user()->username }}
                    </div>

                    <!-- Email -->
                    <div class="info-box">
                        {{ Auth::user()->email }}
                    </div>

                    <!-- Phone Number -->
                    <div class="info-box">
                        {{ Auth::user()->phone }}
                    </div>
                    
                    <!-- Address (Tambahan agar lengkap sesuai DB) -->
                    <div class="info-box">
                        {{ Auth::user()->address }}
                    </div>
                </div>
            </div>
        </div>
    </main>

</body>
</html>