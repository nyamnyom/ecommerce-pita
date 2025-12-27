<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container">

        {{-- LOGO --}}
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            Exclusive
        </a>

        {{-- TOGGLER (MOBILE) --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- MENU --}}
        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('shop') }}">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">About</a>
                </li>
            </ul>

            {{-- ACTION --}}
            <div class="d-flex align-items-center gap-3">

                {{-- SEARCH --}}
                <form action="#" method="GET" class="d-flex">
                    <input type="text" name="q" class="form-control form-control-sm"
                           placeholder="Search...">
                </form>

                {{-- CART --}}
                <a href="{{ route('cart') }}" class="text-decoration-none fs-5">
                    🛒
                </a>

                {{-- USER --}}
                <a href="#" class="text-decoration-none fs-5">
                    👤
                </a>

            </div>
        </div>
    </div>
</nav>
