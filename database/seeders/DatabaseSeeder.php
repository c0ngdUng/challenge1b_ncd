<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Idempotent: redeploying never resets an existing account's password or profile.
        foreach ([
            ['teacher1', 'Nguyễn Minh Anh', 'teacher', '0901000001'],
            ['teacher2', 'Trần Hoàng Nam', 'teacher', '0901000002'],
            ['student1', 'Lê Gia Hân', 'student', '0902000001'],
            ['student2', 'Phạm Đức Huy', 'student', '0902000002'],
        ] as [$username, $name, $role, $phone]) {
            User::firstOrCreate(['username' => $username], [
                'name' => $name, 'role' => $role, 'phone' => $phone,
                'email' => $username.'@classroom.example', 'password' => '123456a@A',
            ]);
        }
    }
}
