@extends('layouts.app')

@section('title', 'Подать заявку — Учусь.РФ')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h2 class="mb-0 h4">Оформление заявки на курс</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('apply.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Курс *</label>
                        <select name="course" class="form-select" required>
                            <option value="">Выберите курс</option>
                            @foreach($courses as $c)
                                <option value="{{ $c }}" {{ old('course') == $c ? 'selected' : '' }}>{{ $c }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Предпочтительная дата начала обучения *</label>
                        <input type="date" name="start_date" class="form-control" required min="{{ date('Y-m-d') }}" value="{{ old('start_date') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Способ оплаты *</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="">Выберите способ оплаты</option>
                            @foreach($payments as $p)
                                <option value="{{ $p }}" {{ old('payment_method') == $p ? 'selected' : '' }}>{{ $p }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Отправить заявку</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
