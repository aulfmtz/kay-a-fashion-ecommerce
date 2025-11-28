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
            {{-- Search Icon & Hidden Form --}}
            <div class="search-container">
                {{-- Icon yang akan di-click --}}
                <a href="#" id="search-icon"><i class="fas fa-search"></i></a>

                {{-- Form Pencarian (Tersembunyi secara default) --}}
                <form action="{{ route('search') }}" method="GET" id="search-form" class="hidden-search">
                    <input type="search" name="query" placeholder="Search..." required>
                    {{-- Tombol submit dipicu saat menekan Enter di input field --}}
                </form>
            </div>
            {{-- End Search Toggle --}}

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

<script src="{{ asset('js/header.js') }}"></script>