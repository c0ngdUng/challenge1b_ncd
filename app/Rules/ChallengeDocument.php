<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class ChallengeDocument implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile || ! $value->isValid()) {
            $fail('File TXT không hợp lệ.');

            return;
        }
        $name = $value->getClientOriginalName();
        if (strlen($name) > 255 || ! preg_match('/\A[A-Za-z0-9]+(?: [A-Za-z0-9]+)*\.[tT][xX][tT]\z/D', $name)) {
            $fail('Tên file TXT chỉ gồm chữ không dấu/chữ số; các từ cách nhau đúng một khoảng trắng.');

            return;
        }
        $text = file_get_contents($value->getRealPath());
        if ($text === '' || ! mb_check_encoding($text, 'UTF-8') || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $text) || ! in_array((new \finfo(FILEINFO_MIME_TYPE))->file($value->getRealPath()), ['text/plain', 'text/html'], true)) {
            $fail('File challenge phải chứa văn bản UTF-8 hợp lệ, không rỗng.');
        }
    }
}
