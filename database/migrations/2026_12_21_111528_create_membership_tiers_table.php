<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membership_tiers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug', 30)->unique();
            $table->unsignedSmallInteger('rank')->unique();
            $table->unsignedBigInteger('minimum_spend')->default(0);
            $table->unsignedInteger('minimum_orders')->default(0);
            $table->decimal('point_multiplier', 4, 2)->default(1);
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->boolean('free_shipping')->default(false);
            $table->boolean('priority_support')->default(false);
            $table->json('benefits')->nullable();
            $table->string('color', 20)->default('#64748b');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_tiers');
    }
};
