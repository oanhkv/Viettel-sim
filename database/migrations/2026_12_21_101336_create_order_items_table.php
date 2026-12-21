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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sim_id')->nullable()->constrained()->nullOnDelete();
            $table->string('sku', 40);
            $table->string('phone_number', 10);
            $table->string('category_name');
            $table->string('package_name')->nullable();
            $table->unsignedBigInteger('unit_price');
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->unsignedBigInteger('total');
            $table->timestamps();

            $table->unique(['order_id', 'sim_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
