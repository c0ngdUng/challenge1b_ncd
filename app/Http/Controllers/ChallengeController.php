<?php

namespace App\Http\Controllers;

use App\Models\Challenge;
use App\Rules\ChallengeDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ChallengeController extends Controller
{
    public function index()
    {
        return view('challenges.index', ['challenges' => Challenge::with('teacher')->latest()->paginate(10)]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'], 'hint' => ['required', 'string', 'max:3000'],
            'file' => ['required', 'file', 'max:256', new ChallengeDocument],
        ]);
        $directory = bin2hex(random_bytes(16));
        $folder = 'challenges/'.$directory;
        // Keep the original filename only on the private filesystem, never in DB/log/session.
        Storage::disk('private')->putFileAs($folder, $request->file('file'), $request->file('file')->getClientOriginalName());
        try {
            $challenge = Challenge::create(['title' => $data['title'], 'hint' => $data['hint'], 'directory' => $directory, 'created_by' => $request->user()->id]);
        } catch (\Throwable $e) {
            Storage::disk('private')->deleteDirectory($folder);
            throw $e;
        }

        return redirect()->route('challenges.show', $challenge)->with('status', 'Đã tạo challenge. Sinh viên có thể bắt đầu giải đố.');
    }

    public function show(Challenge $challenge)
    {
        return view('challenges.show', compact('challenge'));
    }

    public function solve(Request $request, Challenge $challenge)
    {
        $data = $request->validate(['answer' => ['required', 'string', 'max:255']]);
        $files = Storage::disk('private')->files('challenges/'.$challenge->directory);
        abort_unless(count($files) === 1, 404, 'Nội dung challenge tạm thời không khả dụng.');
        $filename = basename($files[0]);
        $expected = strtolower(pathinfo($filename, PATHINFO_FILENAME));
        $answer = strtolower(trim($data['answer']));
        if (str_ends_with($answer, '.txt')) {
            $answer = substr($answer, 0, -4);
        }
        if (! hash_equals($expected, $answer)) {
            return response()->view('challenges.show', ['challenge' => $challenge, 'incorrect' => true], 422);
        }

        return response()->view('challenges.show', ['challenge' => $challenge, 'solvedContent' => Storage::disk('private')->get($files[0])]);
    }

    public function destroy(Challenge $challenge)
    {
        $folder = 'challenges/'.$challenge->directory;
        $challenge->delete();
        Storage::disk('private')->deleteDirectory($folder);

        return redirect()->route('challenges.index')->with('status', 'Đã xóa challenge.');
    }
}
