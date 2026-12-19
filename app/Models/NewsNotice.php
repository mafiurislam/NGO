<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsNotice extends Model
{
    protected $fillable = ['type', 'title', 'slug', 'content', 'publication_date', 'is_published'];

    protected $casts = [
        'publication_date' => 'date',
        'is_published' => 'boolean',
    ];
}
