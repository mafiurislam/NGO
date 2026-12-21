<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'member_uid', 'full_name', 'address', 'dob', 'project_name', 'district',
        'phone', 'educational_qualification', 'education', 'caste', 'worker_category',
        'state', 'email', 'photo_path', 'aadhaar_path', 'status', 'admin_notes', 'registered_at'
    ];

    protected $casts = [
        'dob' => 'date',
        'registered_at' => 'datetime',
    ];
}
