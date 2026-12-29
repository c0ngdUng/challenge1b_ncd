<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Submission;
use App\Rules\UploadedDocument;
use App\Services\PrivateUploads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    public function store(Request $request, Assignment $assignment, PrivateUploads $uploads)
    {
        $request->validate(['file' => ['required', 'file', 'max:10240', new UploadedDocument]]);
        $metadata = $uploads->store($request->file('file'), 'submissions');
        $old = null;
        try {
            DB::transaction(function () use ($assignment, $request, $metadata, &$old) {
                Assignment::whereKey($assignment->id)->lockForUpdate()->firstOrFail();
                $submission = Submission::firstOrNew(['assignment_id' => $assignment->id, 'student_id' => $request->user()->id]);
                $old = $submission->file_path;
                $submission->fill($metadata)->save();
            });
        } catch (\Throwable $e) {
            Storage::disk('private')->delete($metadata['file_path']);
            throw $e;
        }
        if ($old) {
            Storage::disk('private')->delete($old);
        }

        return redirect()->route('assignments.show', $assignment)->with('status', 'Nộp bài thành công. Giáo viên đã có thể xem bài làm.');
    }

    public function index(Assignment $assignment)
    {
        return view('submissions.index', ['assignment' => $assignment, 'submissions' => $assignment->submissions()->with('student')->latest('updated_at')->paginate(15)]);
    }

    public function download(Submission $submission)
    {
        abort_unless(Storage::disk('private')->exists($submission->file_path), 404);

        return Storage::disk('private')->download($submission->file_path, $submission->original_name, ['X-Content-Type-Options' => 'nosniff']);
    }
}
