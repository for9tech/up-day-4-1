<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Учусь.РФ')</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        @font-face {
            font-family: 'Inter';
            src: url('{{ asset('fonts/Inter-VariableFont_opsz,wght.ttf') }}') format('truetype');
            font-weight: 100 900;
            font-display: swap;
        }
        body { font-family: 'Inter', sans-serif; font-size: 16px; background-color: #f8f9fa; }
        h1 { font-size: 36px; font-weight: 700; color: #0d47a1; }
        .navbar { background-color: #007bff !important; }
        .navbar-brand, .nav-link { color: #ffffff !important; }
        .btn-primary { background-color: #007bff; border-color: #007bff; }
        .btn-primary:hover { background-color: #0d47a1; }
        .footer { background-color: #0d47a1; color: white; padding: 20px 0; margin-top: 40px; }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">Учусь.РФ</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Главная</a></li>
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('cabinet') }}">Личный кабинет</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('apply') }}">Подать заявку</a></li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link">Выход</button>
                        </form>
                    </li>
                @else
                    @if(session('is_admin'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Панель администратора</a></li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link">Выход</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Вход</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Регистрация</a></li>
                    @endif
                @endauth
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>

<footer class="footer">
    <div class="container text-center">
        <p class="mb-0">&copy; 2026 Учусь.РФ. Портал онлайн курсов повышения квалификации, переподготовки и охраны труда.</p>
    </div>
</footer>

<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
@stack('scripts')
</body>
</html>
