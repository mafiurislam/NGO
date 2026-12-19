<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = ['title', 'description', 'category', 'file_path', 'publication_date', 'is_published'];

    protected $casts = [
        'publication_date' => 'date',
        'is_published' => 'boolean',
    ];
}
