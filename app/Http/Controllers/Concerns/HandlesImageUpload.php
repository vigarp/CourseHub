<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

trait HandlesImageUpload
{
    /**
     * Simpan gambar ke public/assets/images dan kembalikan nama filenya.
     */
    protected function storeImage(UploadedFile $file): string
    {
        $name = 'upload-'.time().'-'.Str::random(6).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('assets/images'), $name);

        return $name;
    }

    /**
     * Hapus gambar hasil upload. Gambar bawaan (seeder) tidak ikut dihapus.
     */
    protected function deleteImage(?string $name): void
    {
        if ($name && str_starts_with($name, 'upload-') && file_exists(public_path('assets/images/'.$name))) {
            unlink(public_path('assets/images/'.$name));
        }
    }
}
