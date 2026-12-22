<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('fulfillment_type', 20)->default('physical')->after('customer_phone');
            $table->string('delivery_email')->nullable()->after('address_line');
            $table->string('device_model')->nullable()->after('delivery_email');
            $table->string('preferred_delivery_time', 100)->nullable()->after('device_model');
            $table->boolean('physical_sim_confirmation')->default(false)->after('preferred_delivery_time');
            $table->boolean('esim_compatible')->default(false)->after('physical_sim_confirmation');
            $table->boolean('activation_consent')->default(false)->after('esim_compatible');
            $table->boolean('identity_verification_consent')->default(false)->after('activation_consent');

            $table->index(['fulfillment_type', 'created_at']);
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->string('sim_type', 20)->nullable()->after('package_name');
            $table->string('fulfillment_type', 20)->default('physical')->after('sim_type');
            $table->json('package_snapshot')->nullable()->after('fulfillment_type');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['sim_type', 'fulfillment_type', 'package_snapshot']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['fulfillment_type', 'created_at']);
            $table->dropColumn([
                'fulfillment_type',
                'delivery_email',
                'device_model',
                'preferred_delivery_time',
                'physical_sim_confirmation',
                'esim_compatible',
                'activation_consent',
                'identity_verification_consent',
            ]);
        });
    }
};
