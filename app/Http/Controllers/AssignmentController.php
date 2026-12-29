<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Rules\UploadedDocument;
use App\Services\PrivateUploads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    public function index()
    {
        return view('assignments.index', ['assignments' => Assignment::with('teacher')->latest()->paginate(10)]);
    }

    public function store(Request $request, PrivateUploads $uploads)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'], 'description' => ['nullable', 'string', 'max:5000'],
            'file' => ['required', 'file', 'max:10240', new UploadedDocument],
        ]);
        $metadata = $uploads->store($request->file('file'), 'assignments');
        try {
            $assignment = Assignment::create(collect($data)->except('file')->all() + $metadata + ['created_by' => $request->user()->id]);
        } catch (\Throwable $e) {
            Storage::disk('private')->delete($metadata['file_path']);
            throw $e;
        }

        return redirect()->route('assignments.show', $assignment)->with('status', 'Đã giao bài tập mới.');
    }

    public function show(Request $request, Assignment $assignment)
    {
        $assignment->load('teacher');
        $submission = $request->user()->isTeacher() ? null : $assignment->submissions()->where('student_id', $request->user()->id)->first();

        return view('assignments.show', compact('assignment', 'submission'));
    }

    public function download(Assignment $assignment)
    {
        abort_unless(Storage::disk('private')->exists($assignment->file_path), 404);

        return Storage::disk('private')->download($assignment->file_path, $assignment->original_name, ['X-Content-Type-Options' => 'nosniff']);
    }

    public function destroy(Assignment $assignment)
    {
        $files = $assignment->submissions()->pluck('file_path')->push($assignment->file_path)->all();
        $assignment->delete();
        Storage::disk('private')->delete($files);

        return redirect()->route('assignments.index')->with('status', 'Đã xóa bài tập và bài nộp liên quan.');
    }
}
