<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('membership_tier_id')->constrained()->restrictOnDelete();
            $table->integer('points')->default(0);
            $table->unsignedBigInteger('lifetime_spend')->default(0);
            $table->unsignedBigInteger('yearly_spend')->default(0);
            $table->unsignedInteger('total_orders')->default(0);
            $table->timestamp('joined_at')->useCurrent();
            $table->timestamp('upgraded_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_memberships');
    }
};
