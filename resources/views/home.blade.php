@extends('layouts.app')

@section('title', 'Учусь.РФ — Онлайн курсы')

@section('content')
<div class="hero bg-primary text-white p-5 rounded mb-4" style="background: linear-gradient(135deg, #007bff, #0d47a1);">
    <div class="row align-items-center">
        <div class="col-md-7">
            <h1 class="text-white">Учусь.РФ</h1>
            <p class="lead">Информационная система для записи на онлайн курсы повышения квалификации, переподготовки и охраны труда.</p>
            <a href="{{ route('register') }}" class="btn btn-light btn-lg me-2">Регистрация</a>
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">Войти</a>
        </div>
        <div class="col-md-5">
            <img src="{{ asset('assets/hero.png') }}" class="img-fluid rounded" alt="Онлайн обучение" onerror="this.style.display='none'">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <img src="{{ asset('assets/course_1.jpg') }}" class="card-img-top" alt="Повышение квалификации" style="height: 180px; object-fit: cover;">
            <div class="card-body">
                <h3 class="card-title">Повышение квалификации</h3>
                <p class="card-text">Курсы для профессионального роста и обновления знаний.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <img src="{{ asset('assets/все-курсы.jpg') }}" class="card-img-top" alt="Переподготовка" style="height: 180px; object-fit: cover;">
            <div class="card-body">
                <h3 class="card-title">Переподготовка</h3>
                <p class="card-text">Получите новую профессию дистанционно.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <img src="{{ asset('assets/Приглашение_на_курсы.jpg') }}" class="card-img-top" alt="Охрана труда" style="height: 180px; object-fit: cover;">
            <div class="card-body">
                <h3 class="card-title">Охрана труда</h3>
                <p class="card-text">Обязательные курсы по безопасности и охране труда.</p>
            </div>
        </div>
    </div>
</div>

<div class="alert alert-info mt-3">
    <strong>Для администратора:</strong> логин <code>Admin26</code>, пароль <code>Demo20</code>
</div>
@endsection
