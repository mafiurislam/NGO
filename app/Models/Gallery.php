<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = ['title', 'category', 'media_type', 'file_path', 'youtube_url', 'caption', 'is_published'];

    protected $casts = ['is_published' => 'boolean'];
}
