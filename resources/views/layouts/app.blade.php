<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'NovaShop') | NovaShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {background:#f4f7fc;color:#172b4d;}
        .navbar {background:#163c78;}
        .navbar-brand {font-weight:800;}
        .card {border:0;border-radius:18px;box-shadow:0 5px 25px #172b4d15;}
        .btn {border-radius:9px;}
        .table {vertical-align:middle;}
        .hero {
            background:linear-gradient(120deg,#10254d,#3979df);
            color:white;
            padding:55px 40px;
            border-radius:22px;
        }
        footer {color:#73829c;}
        .nav-active {
            border-bottom:2px solid white;
            padding-bottom:4px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark py-3">
        <div class="container d-flex flex-wrap gap-3">
            <a class="navbar-brand" href="{{ route('home') }}">
                NovaShop
            </a>

            <div class="d-flex flex-wrap align-items-center gap-4">
                <a class="text-white text-decoration-none {{ request()->routeIs('home') ? 'nav-active' : '' }}"
                   href="{{ route('home') }}">Головна</a>

                <a class="text-white text-decoration-none {{ request()->routeIs('products.*') ? 'nav-active' : '' }}"
                   href="{{ route('products.index') }}">Товари</a>

                <a class="text-white text-decoration-none {{ request()->routeIs('categories.*') ? 'nav-active' : '' }}"
                   href="{{ route('categories.index') }}">Категорії</a>

                @auth
                    <a class="text-white text-decoration-none {{ request()->routeIs('orders.*') ? 'nav-active' : '' }}"
                       href="{{ route('orders.index') }}">Замовлення</a>
                @endauth
            </div>

            @if(auth()->user()?->role === 'admin')
                <div class="dropdown">
                    <button class="btn btn-outline-light dropdown-toggle"
                            type="button"
                            data-bs-toggle="dropdown">
                        Адміністрування
                    </button>

                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="{{ route('entities.index', 'users') }}">
                                Користувачі
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('entities.index', 'carts') }}">
                                Кошики
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('entities.index', 'payments') }}">
                                Оплати
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('entities.index', 'deliveries') }}">
                                Доставка
                            </a>
                        </li>
                    </ul>
                </div>
            @endif

            <div class="d-flex align-items-center gap-3">
                @auth
                    <span class="text-white small">
                        {{ auth()->user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button class="btn btn-outline-light btn-sm" type="submit">
                            Вийти
                        </button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                        Увійти
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-light btn-sm">
                        Реєстрація
                    </a>
                @endguest
            </div>
        </div>
    </nav>

    <main class="container py-5">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="container text-center py-4">
        <hr>
        NovaShop © 2026 · Laravel & Blade
        <br>
        Лабораторна робота №8 · REST API, Sanctum та Swagger
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>