<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function create()
    {
        return view('students.form', ['student' => new User]);
    }

    public function store(StudentRequest $request)
    {
        $data = $request->safe()->except(['role']);
        $student = User::create($data + ['role' => 'student']);

        return redirect()->route('users.show', $student)->with('status', 'Đã thêm sinh viên.');
    }

    public function edit(User $student)
    {
        abort_unless($student->role === 'student', 404);

        return view('students.form', compact('student'));
    }

    public function update(StudentRequest $request, User $student)
    {
        abort_unless($student->role === 'student', 404);
        $data = $request->safe()->except(['role']);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $passwordChanged = isset($data['password']);
        DB::transaction(function () use ($student, $data, $passwordChanged) {
            $student->update($data);
            if ($passwordChanged) {
                DB::table('sessions')->where('user_id', $student->id)->delete();
            }
        });

        return redirect()->route('users.show', $student)->with('status', 'Đã cập nhật sinh viên.');
    }

    public function destroy(User $student)
    {
        abort_unless($student->role === 'student', 404);
        $files = Submission::where('student_id', $student->id)->pluck('file_path')->all();
        DB::transaction(function () use ($student) {
            DB::table('sessions')->where('user_id', $student->id)->delete();
            $student->delete();
        });
        Storage::disk('private')->delete($files);

        return redirect()->route('users.index')->with('status', 'Đã xóa sinh viên và các bài nộp liên quan.');
    }
}
