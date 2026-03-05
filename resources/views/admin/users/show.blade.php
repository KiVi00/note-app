@extends('admin.layout')

@section('content')
    <h1>Пользователь: {{ $user->name }}</h1>
    <dl class="row">
        <dt class="col-sm-2">ID</dt>
        <dd class="col-sm-10">{{ $user->id }}</dd>

        <dt class="col-sm-2">Имя</dt>
        <dd class="col-sm-10">{{ $user->name }}</dd>

        <dt class="col-sm-2">Email</dt>
        <dd class="col-sm-10">{{ $user->email }}</dd>

        <dt class="col-sm-2">Администратор</dt>
        <dd class="col-sm-10">{{ $user->is_admin ? 'Да' : 'Нет' }}</dd>

        <dt class="col-sm-2">Дата регистрации</dt>
        <dd class="col-sm-10">{{ $user->created_at->format('d.m.Y H:i') }}</dd>
    </dl>

    <h3>Заметки пользователя</h3>
    @if($user->notes->count())
        <ul>
            @foreach($user->notes as $note)
                <li>{{ Str::limit($note->note, 100) }} <em>({{ $note->created_at->format('d.m.Y') }})</em></li>
            @endforeach
        </ul>
    @else
        <p>У пользователя нет заметок.</p>
    @endif

    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning">Редактировать</a>
    <a href="{{ route('admin.users') }}" class="btn btn-secondary">Назад</a>
    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Вы уверены, что хотите удалить этого пользователя? Все его заметки также будут удалены.');">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger">Удалить пользователя</button>
</form>
@endsection