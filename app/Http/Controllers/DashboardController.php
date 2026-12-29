<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Challenge;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        return view('dashboard', [
            'studentCount' => User::where('role', 'student')->count(),
            'teacherCount' => User::where('role', 'teacher')->count(),
            'assignmentCount' => Assignment::count(), 'challengeCount' => Challenge::count(),
            'assignments' => Assignment::with('teacher')->latest()->take(4)->get(),
            'messages' => Message::with('sender')->where('recipient_id', $request->user()->id)->latest()->take(3)->get(),
        ]);
    }
}
