<header class="site-header">
    <a class="brand" href="{{ route('dashboard') }}" aria-label="Picera Pro home">
        <span class="brand-mark" aria-hidden="true"><i class="fa-solid fa-camera"></i></span>
        <span>PICERA <span>PRO</span></span>
    </a>

    <nav class="header-actions" aria-label="Main navigation">
        {{-- <a class="header-link" href="https://picerapro.com">How It Works</a> --}}

        <div class="dropdown language-dropdown">
            <button class="dropdown-trigger" type="button" aria-haspopup="true">
                English <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
            </button>
            <div class="dropdown-menu language-menu" role="menu">
                @foreach(['English', 'Español', 'Français', 'Deutsch', 'Italiano', 'Português', 'Русский', '日本語', '한국어', '中文', 'العربية', 'हिन्दी', 'Nederlands', 'Türkçe', 'Polski', 'Українська'] as $language)
                    <a href="#" role="menuitem">{{ $language }}</a>
                @endforeach
            </div>
        </div>

        @auth
            <div class="dropdown">
                <button class="dropdown-trigger profile-trigger" type="button" aria-label="Account menu"
                    aria-haspopup="true">
                    @if(auth()->user()->avatar)
                        <img src="{{ asset(auth()->user()->avatar) }}" alt="">
                    @else
                        <i class="fa-solid fa-user" aria-hidden="true"></i>
                    @endif
                </button>
                <div class="dropdown-menu">
                    <a href="{{ route('profile.edit') }}">My Profile</a>
                    <a href="#">My Order</a>
                    <form class="logout-form" action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                </div>
            </div>
        @endauth

        @guest
            <a class="header-link" href="{{ route('login') }}">Login</a>
        @endguest
    </nav>
</header>
