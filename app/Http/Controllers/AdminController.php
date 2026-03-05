<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'users_count' => User::count(),
            'notes_count' => Note::count(),
            'jobs_count' => DB::table('jobs')->count(),
            'failed_jobs_count' => DB::table('failed_jobs')->count(),
        ];
        return view('admin.dashboard', compact('stats'));
    }

    public function users()
    {
        $users = User::withCount('notes')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function userShow(User $user)
    {
        $user->load('notes');
        return view('admin.users.show', compact('user'));
    }

    public function userEdit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function userUpdate(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'is_admin' => 'boolean',
        ]);

        $user->update($request->only('name', 'email', 'is_admin'));

        return redirect()->route('admin.users.show', $user)->with('success', 'Пользователь обновлён.');
    }
    public function userDestroy(User $user)
{
    // Удаляем все заметки пользователя (чтобы избежать ошибок внешнего ключа)
    $user->notes()->delete();
    
    // Удаляем самого пользователя
    $user->delete();
    
    return redirect()->route('admin.users')->with('success', 'Пользователь и его заметки успешно удалены.');
}

    public function notes()
    {
        $notes = Note::with('user')->latest()->paginate(15);
        return view('admin.notes.index', compact('notes'));
    }

    public function noteShow(Note $note)
    {
        return view('admin.notes.show', compact('note'));
    }

    public function noteDestroy(Note $note)
    {
        $note->delete();
        return redirect()->route('admin.notes')->with('success', 'Заметка удалена.');
    }

    public function jobs()
    {
        $jobs = DB::table('jobs')->paginate(15);
        $failed_jobs = DB::table('failed_jobs')->paginate(15);
        return view('admin.jobs', compact('jobs', 'failed_jobs'));
    }
}