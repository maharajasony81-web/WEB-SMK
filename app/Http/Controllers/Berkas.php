<?php

namespace App\Http\Controllers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/** Menyimpan dan menghapus file unggahan di public/uploads */
trait Berkas
{
    protected function simpanBerkas(UploadedFile $file, string $folder): string
    {
        $nama = Str::random(30).'.'.$file->extension();
        $file->move(public_path("uploads/$folder"), $nama);

        return "uploads/$folder/$nama";
    }

    protected function hapusBerkas(?string $path): void
    {
        if ($path) {
            File::delete(public_path($path));
        }
    }
}
