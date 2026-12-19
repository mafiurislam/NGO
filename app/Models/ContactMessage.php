<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = ['name', 'mobile', 'email', 'subject', 'message', 'is_read', 'admin_reply'];

    protected $casts = ['is_read' => 'boolean'];
}
