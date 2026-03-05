@extends('admin.layout')

@section('content')
    <h1>Все заметки</h1>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Заметка</th>
                <th>Автор</th>
                <th>Дата</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($notes as $note)
            <tr>
                <td>{{ $note->id }}</td>
                <td>{{ Str::limit($note->note, 100) }}</td>
                <td>{{ $note->user->name ?? 'Неизвестно' }}</td>
                <td>{{ $note->created_at->format('d.m.Y H:i') }}</td>
                <td>
                    <a href="{{ route('admin.notes.show', $note) }}" class="btn btn-sm btn-info">Просмотр</a>
                    <form action="{{ route('admin.notes.destroy', $note) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить заметку?')">Удалить</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $notes->links() }}
@endsection