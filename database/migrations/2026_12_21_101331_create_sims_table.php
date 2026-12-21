<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('warehouse_id')->constrained()->restrictOnDelete();
            $table->string('sku', 40)->unique();
            $table->string('phone_number', 10)->unique();
            $table->string('prefix', 4);
            $table->string('sim_type', 20);
            $table->json('number_patterns')->nullable();
            $table->string('package_name')->nullable();
            $table->string('data_allowance')->nullable();
            $table->unsignedInteger('voice_minutes')->default(0);
            $table->unsignedInteger('sms_allowance')->default(0);
            $table->unsignedSmallInteger('commitment_months')->default(0);
            $table->unsignedBigInteger('monthly_fee')->default(0);
            $table->unsignedBigInteger('cost_price')->default(0);
            $table->unsignedBigInteger('price');
            $table->unsignedBigInteger('original_price')->nullable();
            $table->string('iccid', 20)->nullable()->unique();
            $table->string('status', 20)->default('available');
            $table->timestamp('reserved_until')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'is_active', 'price']);
            $table->index(['prefix', 'sim_type']);
            $table->index(['is_featured', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sims');
    }
};
