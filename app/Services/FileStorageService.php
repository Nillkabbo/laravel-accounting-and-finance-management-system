<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileStorageService
{
    public function store(UploadedFile $file, string $path = 'expenses'): string
    {
        return Storage::disk('local')->putFile($path, $file);
    }

    public function url(string $path): string
    {
        return Storage::disk('local')->url($path);
    }
}
