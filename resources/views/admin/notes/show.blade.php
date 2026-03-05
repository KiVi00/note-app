@extends('admin.layout')

@section('content')
  <h1>Заметка #{{ $note->id }}</h1>
  <dl class="row">
    <dt class="col-sm-2">Автор</dt>
    <dd class="col-sm-10">{{ $note->user->name ?? 'Неизвестно' }} ({{ $note->user->email ?? '' }})</dd>

    <dt class="col-sm-2">Дата создания</dt>
    <dd class="col-sm-10">{{ $note->created_at->format('d.m.Y H:i') }}</dd>

    <dt class="col-sm-2">Содержимое</dt>
    <dd class="col-sm-10">{{ $note->note }}</dd>
  </dl>
  <a href="{{ route('admin.notes') }}" class="btn btn-secondary">Назад</a>
@endsection