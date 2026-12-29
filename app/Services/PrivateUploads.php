<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PrivateUploads
{
    public function store(UploadedFile $file, string $folder): array
    {
        $name = bin2hex(random_bytes(16)).'.'.strtolower($file->getClientOriginalExtension());
        $path = Storage::disk('private')->putFileAs($folder, $file, $name);

        return ['file_path' => $path, 'original_name' => $file->getClientOriginalName(), 'size' => $file->getSize()];
    }
}
