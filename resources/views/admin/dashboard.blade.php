@extends('admin.layout')

@section('content')
    <h1>Панель управления</h1>
    <div class="row mt-4 gap-3">
        <div class="col-md-3 w-100">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Пользователи</h5>
                    <p class="card-text display-4">{{ $stats['users_count'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 w-100">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Заметки</h5>
                    <p class="card-text display-4">{{ $stats['notes_count'] }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection