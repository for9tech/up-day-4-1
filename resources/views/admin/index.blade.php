@extends('layouts.app')

@section('title', 'Панель администратора — Учусь.РФ')

@section('content')
<h1>Панель управления администратора</h1>
<p>Всего заявок: {{ $applications->count() }}</p>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Пользователь</th>
                <th>ФИО</th>
                <th>Контакты</th>
                <th>Курс</th>
                <th>Дата начала</th>
                <th>Оплата</th>
                <th>Статус</th>
                <th>Дата подачи</th>
                <th>Действие</th>
            </tr>
        </thead>
        <tbody>
            @forelse($applications as $app)
            <tr>
                <td>{{ $app->id }}</td>
                <td>{{ $app->user->login }}</td>
                <td>{{ $app->user->fio }}</td>
                <td>
                    {{ $app->user->phone }}<br>
                    {{ $app->user->email }}
                </td>
                <td>{{ $app->course }}</td>
                <td>{{ $app->start_date->format('d.m.Y') }}</td>
                <td>{{ $app->payment_method }}</td>
                <td>
                    <span class="badge 
                        @if($app->status === 'Новая') bg-secondary
                        @elseif($app->status === 'Идет обучение') bg-warning text-dark
                        @else bg-success @endif">
                        {{ $app->status }}
                    </span>
                </td>
                <td>{{ $app->created_at->format('d.m.Y H:i') }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.status', $app) }}" class="d-flex gap-1">
                        @csrf
                        <select name="status" class="form-select form-select-sm">
                            <option value="Новая" {{ $app->status === 'Новая' ? 'selected' : '' }}>Новая</option>
                            <option value="Идет обучение" {{ $app->status === 'Идет обучение' ? 'selected' : '' }}>Идет обучение</option>
                            <option value="Обучение завершено" {{ $app->status === 'Обучение завершено' ? 'selected' : '' }}>Обучение завершено</option>
                        </select>
                        <button type="submit" class="btn btn-sm btn-primary">Изменить</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="10" class="text-center">Заявок пока нет</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
