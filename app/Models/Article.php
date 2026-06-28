<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Article extends Model
{
    protected $fillable = ['title', 'subtitle', 'body', 'image'];

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }
}