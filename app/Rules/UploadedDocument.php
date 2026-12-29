<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class UploadedDocument implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile || ! $value->isValid()) {
            $fail('File tải lên không hợp lệ.');

            return;
        }
        $name = $value->getClientOriginalName();
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $types = [
            'txt' => ['text/plain'], 'csv' => ['text/plain', 'text/csv', 'application/csv'],
            'pdf' => ['application/pdf'], 'zip' => ['application/zip', 'application/x-zip-compressed'],
            'png' => ['image/png'], 'jpg' => ['image/jpeg'], 'jpeg' => ['image/jpeg'],
            'doc' => ['application/msword', 'application/CDFV2'],
            'xls' => ['application/vnd.ms-excel', 'application/CDFV2'],
            'ppt' => ['application/vnd.ms-powerpoint', 'application/CDFV2'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
            'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip'],
            'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation', 'application/zip'],
        ];
        if (strlen($name) > 255 || preg_match('/[\x00-\x1F\x7F\/\\\\]/', $name) || ! isset($types[$ext]) || ! in_array((new \finfo(FILEINFO_MIME_TYPE))->file($value->getRealPath()), $types[$ext], true)) {
            $fail('Định dạng hoặc nội dung file không hợp lệ. Chọn tài liệu, ZIP hoặc ảnh được hỗ trợ.');

            return;
        }
        if (in_array($ext, ['txt', 'csv'], true)) {
            $content = file_get_contents($value->getRealPath());
            if (! mb_check_encoding($content, 'UTF-8') || str_contains($content, "\0")) {
                $fail('TXT/CSV phải là văn bản UTF-8 hợp lệ.');
            }
        }
        if (in_array($ext, ['docx', 'xlsx', 'pptx'], true)) {
            $zip = new \ZipArchive;
            if ($zip->open($value->getRealPath()) !== true) {
                $fail('File Office không hợp lệ.');

                return;
            }
            $marker = ['docx' => 'word/document.xml', 'xlsx' => 'xl/workbook.xml', 'pptx' => 'ppt/presentation.xml'][$ext];
            $valid = $zip->locateName('[Content_Types].xml') !== false && $zip->locateName($marker) !== false;
            $zip->close();
            if (! $valid) {
                $fail('Nội dung file không khớp với phần mở rộng Office.');
            }
        }
    }
}
