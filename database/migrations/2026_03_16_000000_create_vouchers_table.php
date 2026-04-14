<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('plan_key', 20)->nullable();
            $table->string('plan_name', 50)->nullable();
            $table->string('user_group', 50)->nullable();
            $table->string('period_label', 30)->nullable();
            $table->unsignedInteger('duration_days')->default(0);
            $table->decimal('price', 12, 2)->default(0);
            $table->enum('status', ['ready', 'sold', 'used', 'expired'])->default('ready');
            $table->string('source_status', 50)->nullable();
            $table->string('disabled', 10)->nullable();
            $table->string('devices', 30)->nullable();
            $table->string('mac_binding', 10)->nullable();
            $table->string('traffic_info', 100)->nullable();
            $table->string('speed_limit', 100)->nullable();
            $table->timestamp('source_created_at')->nullable();
            $table->timestamp('source_activated_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamp('sold_at')->nullable();
            $table->timestamp('used_at')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_phone', 30)->nullable();
            $table->string('notes')->nullable();
            $table->string('source_file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
