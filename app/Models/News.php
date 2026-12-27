<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\NewsFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['title', 'slug', 'content', 'image', 'category_id', 'user_id'])]
class News extends Model
{
    /** @use HasFactory<NewsFactory> */
    use HasFactory, HasUniqueSlug;

    protected function casts(): array
    {
        return [
            'category_id' => 'integer',
            'user_id' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
