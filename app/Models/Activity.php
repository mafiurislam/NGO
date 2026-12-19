<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'title', 'slug', 'short_description', 'description', 'activity_date',
        'location', 'featured_image', 'gallery_images', 'video_links', 'related_document', 'is_published'
    ];

    protected $casts = [
        'activity_date' => 'date',
        'gallery_images' => 'array',
        'video_links' => 'array',
        'is_published' => 'boolean',
    ];
}
