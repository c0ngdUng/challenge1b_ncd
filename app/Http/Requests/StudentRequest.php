<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isTeacher() === true;
    }

    public function rules(): array
    {
        $student = $this->route('student');

        return [
            'username' => ['required', 'string', 'max:50', 'regex:/\A[a-zA-Z0-9_]+\z/', Rule::unique('users')->ignore($student)],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($student)],
            'phone' => ['required', 'string', 'regex:/\A\+?[0-9]{8,15}\z/'],
            'password' => [$student ? 'nullable' : 'required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
            'role' => ['prohibited'],
        ];
    }
}
