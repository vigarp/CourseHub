<?php

namespace App\Models;

use Database\Factories\CourseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    /** @use HasFactory<CourseFactory> */
    use HasFactory;

    /**
     * Daftar kategori standar kursus.
     *
     * @var list<string>
     */
    public const CATEGORIES = [
        'Web Development',
        'Data Science',
        'UI/UX Design',
        'Mobile Development',
        'Cloud & DevOps',
        'Cyber Security',
        'Database',
    ];

    protected $fillable = [
        'title',
        'slug',
        'instructor',
        'duration',
        'image',
        'price',
        'category',
        'description',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getFormattedPriceAttribute(): string
    {
        if ($this->price <= 0) {
            return 'Gratis';
        }

        return 'Rp '.number_format($this->price, 0, ',', '.');
    }
}
