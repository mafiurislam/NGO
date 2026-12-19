<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    protected $fillable = [
        'org_name', 'registration_number', 'address', 'phone', 'whatsapp_number',
        'email', 'logo_path', 'footer_intro', 'google_maps_embed', 'donation_purpose',
        'payment_details_verified', 'payment_upi_id', 'donation_qr_image',
        'bank_name', 'bank_account_holder', 'bank_account_number', 'bank_ifsc_code',
        'bank_branch', 'payment_bank_details', 'slider_speed_ms'
    ];

    protected $casts = [
        'payment_details_verified' => 'boolean',
    ];
}
