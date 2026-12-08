<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Book extends Model
{
    protected $fillable = [
        'title', 'isbn', 'category_id', 'author_id',
        'stock', 'year_published', 'publisher', 'description'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }
    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }
}
