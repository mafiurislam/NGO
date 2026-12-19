<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {
            $table->string('donation_qr_image')->nullable()->after('payment_upi_id');
            $table->string('bank_name')->nullable()->after('donation_qr_image');
            $table->string('bank_account_holder')->nullable()->after('bank_name');
            $table->string('bank_account_number')->nullable()->after('bank_account_holder');
            $table->string('bank_ifsc_code')->nullable()->after('bank_account_number');
            $table->string('bank_branch')->nullable()->after('bank_ifsc_code');
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->string('payment_screenshot')->nullable()->after('razorpay_payment_id');
        });
    }

    public function down(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {
            $table->dropColumn([
                'donation_qr_image',
                'bank_name',
                'bank_account_holder',
                'bank_account_number',
                'bank_ifsc_code',
                'bank_branch',
            ]);
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn('payment_screenshot');
        });
    }
};
