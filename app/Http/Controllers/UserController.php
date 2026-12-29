<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate(['q' => ['nullable', 'string', 'max:120'], 'role' => ['nullable', 'in:teacher,student']]);
        $q = $data['q'] ?? '';
        $users = User::query()->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', '%'.$q.'%')->orWhere('username', 'like', '%'.$q.'%')->orWhere('email', 'like', '%'.$q.'%')))
            ->when($data['role'] ?? null, fn ($query, $role) => $query->where('role', $role))
            ->orderBy('role')->orderBy('name')->paginate(12)->withQueryString();

        return view('users.index', compact('users', 'q'));
    }

    public function show(User $user)
    {
        $messages = Message::with('sender')->where('recipient_id', $user->id)->latest()->paginate(10);

        return view('users.show', compact('user', 'messages'));
    }
}
