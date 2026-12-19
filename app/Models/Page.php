<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = ['slug', 'title', 'sections', 'meta_title', 'meta_description'];

    protected $casts = ['sections' => 'array'];
}
