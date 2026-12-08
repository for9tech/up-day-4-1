@extends('layouts.app')

@section('title', 'Личный кабинет — Учусь.РФ')

@section('content')
<h1>Личный кабинет</h1>
<p class="lead">Добро пожаловать, {{ $user->fio }}!</p>

<h2 class="mt-4">История моих заявок</h2>
@if($applications->isEmpty())
    <div class="alert alert-info">У вас пока нет заявок. <a href="{{ route('apply') }}">Подать заявку</a></div>
@else
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Курс</th>
                    <th>Дата начала</th>
                    <th>Оплата</th>
                    <th>Статус</th>
                    <th>Дата подачи</th>
                    <th>Отзыв</th>
                </tr>
            </thead>
            <tbody>
                @foreach($applications as $app)
                <tr>
                    <td>{{ $app->id }}</td>
                    <td>{{ $app->course }}</td>
                    <td>{{ $app->start_date->format('d.m.Y') }}</td>
                    <td>{{ $app->payment_method }}</td>
                    <td>
                        <span class="badge 
                            @if($app->status === 'Новая') bg-secondary
                            @elseif($app->status === 'Идет обучение') bg-primary
                            @else bg-success @endif">
                            {{ $app->status }}
                        </span>
                    </td>
                    <td>{{ $app->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        @if($app->review)
                            <span class="text-success">Оставлен</span>
                        @else
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#reviewModal{{ $app->id }}">Оставить</button>
                        @endif
                    </td>
                </tr>

                <div class="modal fade" id="reviewModal{{ $app->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST" action="{{ route('review.store') }}">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title">Отзыв о курсе «{{ $app->course }}»</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="application_id" value="{{ $app->id }}">
                                    <textarea name="review_text" class="form-control" rows="4" required placeholder="Напишите ваш отзыв..."></textarea>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Отправить отзыв</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<h2 class="mt-5">Мои отзывы</h2>
@if($reviews->isEmpty())
    <p class="text-muted">Вы еще не оставляли отзывов.</p>
@else
    @foreach($reviews as $rev)
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">{{ $rev->application->course ?? 'Курс' }}</h5>
                <p class="card-text">{{ $rev->review_text }}</p>
                <small class="text-muted">{{ $rev->created_at->format('d.m.Y H:i') }}</small>
            </div>
        </div>
    @endforeach
@endif

<div class="mt-4">
    <a href="{{ route('apply') }}" class="btn btn-primary">Подать новую заявку</a>
</div>
@endsection
