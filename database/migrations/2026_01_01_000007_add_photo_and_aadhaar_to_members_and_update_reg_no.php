<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            if (!Schema::hasColumn('members', 'photo_path')) {
                $table->string('photo_path')->nullable()->after('email');
            }
            if (!Schema::hasColumn('members', 'aadhaar_path')) {
                $table->string('aadhaar_path')->nullable()->after('photo_path');
            }
        });

        if (Schema::hasTable('website_settings')) {
            DB::table('website_settings')
                ->whereNull('registration_number')
                ->orWhere('registration_number', '')
                ->orWhere('registration_number', '3/22/18043')
                ->update(['registration_number' => 'S/2L1/48043']);
        }
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $cols = array_filter(['photo_path', 'aadhaar_path'], fn ($c) => Schema::hasColumn('members', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
