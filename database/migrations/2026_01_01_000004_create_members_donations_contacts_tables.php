<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('member_uid')->unique();
            $table->string('full_name');
            $table->text('address');
            $table->date('dob');
            $table->string('project_name');
            $table->string('district');
            $table->string('phone', 20);
            $table->string('educational_qualification');
            $table->string('education');
            $table->string('caste');
            $table->enum('worker_category', ['AWW', 'AWH']);
            $table->string('state');
            $table->string('email');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamp('registered_at')->useCurrent();
            $table->timestamps();
        });

        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_id')->unique();
            $table->string('razorpay_order_id')->nullable();
            $table->string('razorpay_payment_id')->nullable();
            $table->string('donor_name');
            $table->string('mobile', 20);
            $table->string('email');
            $table->text('address')->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('payment_method')->default('Razorpay');
            $table->enum('status', ['pending', 'paid', 'failed'])->default('pending');
            $table->string('purpose')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('mobile', 20);
            $table->string('email');
            $table->string('subject');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->text('admin_reply')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('donations');
        Schema::dropIfExists('members');
    }
};
