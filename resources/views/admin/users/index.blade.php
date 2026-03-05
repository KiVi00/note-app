@extends('admin.layout')

@section('content')
  <h1>Пользователи</h1>
  <table class="table table-bordered mt-3">
    <thead>
      <tr>
        <th>ID</th>
        <th>Имя</th>
        <th>Email</th>
        <th>Админ</th>
        <th>Заметок</th>
        <th>Дата регистрации</th>
        <th>Действия</th>
      </tr>
    </thead>
    <tbody>
      @foreach($users as $user)
        <tr>
          <td>{{ $user->id }}</td>
          <td>{{ $user->name }}</td>
          <td>{{ $user->email }}</td>
          <td>{{ $user->is_admin ? 'Да' : 'Нет' }}</td>
          <td>{{ $user->notes_count }}</td>
          <td>{{ $user->created_at->format('d.m.Y H:i') }}</td>
          <td>
            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-info">Просмотр</a>
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-warning">Редактировать</a>
            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display:inline-block;"
              onsubmit="return confirm('Удалить пользователя? Все его заметки будут удалены.');">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
            </form>

          </td>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
  {{ $users->links('pagination::simple-default') }}
@endsection