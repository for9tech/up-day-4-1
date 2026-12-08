@extends('layouts.app')

@section('title', 'Регистрация — Учусь.РФ')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h2 class="mb-0 h4">Регистрация нового пользователя</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Логин *</label>
                        <input type="text" name="login" class="form-control @error('login') is-invalid @enderror" value="{{ old('login') }}" required minlength="6" pattern="[a-zA-Z0-9]{6,}">
                        <div class="form-text">Латинские буквы и цифры, минимум 6 символов</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Пароль *</label>
                        <input type="password" name="password" class="form-control" required minlength="8">
                        <div class="form-text">Минимум 8 символов</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Подтверждение пароля *</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ФИО *</label>
                        <input type="text" name="fio" class="form-control" value="{{ old('fio') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Телефон *</label>
                        <input type="tel" name="phone" class="form-control" value="{{ old('phone') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">E-mail *</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Зарегистрироваться</button>
                </form>
                <div class="text-center mt-3">
                    <a href="{{ route('login') }}">Уже зарегистрированы? Вход</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
