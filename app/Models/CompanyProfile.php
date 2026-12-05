<?php

namespace App\Models;

use Database\Factories\CompanyProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'tagline', 'about', 'vision', 'mission', 'address', 'phone', 'email', 'image'])]
class CompanyProfile extends Model
{
    /** @use HasFactory<CompanyProfileFactory> */
    use HasFactory;

    /**
     * Profil perusahaan hanya satu baris; kembalikan baris pertama atau instance kosong.
     */
    public static function current(): self
    {
        return static::first() ?? new static([
            'name' => 'CourseHub',
            'about' => 'Profil perusahaan belum diisi.',
        ]);
    }
}
