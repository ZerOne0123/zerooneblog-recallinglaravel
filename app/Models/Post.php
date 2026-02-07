<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;
    protected $table = 'post';
    // protected $fillable = ['title', 'id_author', 'id_category', 'slug', 'body'];
    protected $guarded = [];
    protected $with = ['author', 'category'];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_author');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'id_category');
    }

    #[Scope]
    public function scopeFilter(Builder $query, array $fillters): void
    {
        $query->when($fillters['search'] ?? false, function ($query, $search) {
            return $query->where('title', 'like', '%' . $search . '%');
        });

        $query->when($fillters['category'] ?? false, function ($query, $category) {
            return $query->whereHas('category', fn(Builder $query) => $query->where('slug', $category));
        });

        $query->when($fillters['author'] ?? false, function ($query, $author) {
            return $query->whereHas('author', fn(Builder $query) => $query->where('username', $author));
        });
    }
}
