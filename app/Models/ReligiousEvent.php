<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\ReligiousEventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'slug', 'speaker', 'event_date', 'location', 'image', 'description', 'category', 'status'])]
class ReligiousEvent extends Model
{
    /** @use HasFactory<ReligiousEventFactory> */
    use HasFactory, HasUniqueSlug;

    public const CATEGORIES = [
        'Kajian Rutin',
        'Tabligh Akbar',
        'Majelis Dhuha',
        'Tafsir & Hadits',
        'Fiqih Muamalah',
        'Tasawuf & Akhlak',
    ];

    public const STATUSES = ['akan_datang', 'berlangsung', 'selesai'];

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
        ];
    }
}
