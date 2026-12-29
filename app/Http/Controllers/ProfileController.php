<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'username' => ['prohibited'], 'name' => ['prohibited'], 'role' => ['prohibited'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'phone' => ['required', 'string', 'regex:/\A\+?[0-9]{8,15}\z/'],
            'password' => ['nullable', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
            'current_password' => ['required_with:password', 'nullable', 'current_password'],
        ]);
        unset($data['current_password']);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $passwordChanged = isset($data['password']);
        DB::transaction(function () use ($user, $data, $passwordChanged, $request) {
            $user->update($data);
            if ($passwordChanged) {
                DB::table('sessions')->where('user_id', $user->id)->where('id', '!=', $request->session()->getId())->delete();
            }
        });
        if ($passwordChanged) {
            $request->session()->regenerate();
        }

        return back()->with('status', 'Đã lưu thông tin cá nhân.');
    }
}
