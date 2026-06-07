<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class File extends Model
{
    protected $fillable = [
        'name',
        'location',
        'details',
        'content_extracted',
        'category_id',
        'user_id',
        'status',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shares(): HasMany
    {
        return $this->hasMany(FileShare::class);
    }

    public function workflows(): HasMany
    {
        return $this->hasMany(FileWorkflow::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(FileComment::class);
    }
}
