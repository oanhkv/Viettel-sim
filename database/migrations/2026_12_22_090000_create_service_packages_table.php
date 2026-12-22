<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_packages', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name');
            $table->string('eligible_sim_type', 20)->nullable();
            $table->unsignedBigInteger('price');
            $table->string('billing_cycle', 30)->default('month');
            $table->string('cycle_label', 50)->default('Tháng');
            $table->string('data_benefit')->nullable();
            $table->string('onnet_benefit')->nullable();
            $table->string('offnet_benefit')->nullable();
            $table->string('sms_benefit')->nullable();
            $table->json('utilities')->nullable();
            $table->json('free_data_apps')->nullable();
            $table->unsignedSmallInteger('promotion_duration_months')->default(0);
            $table->unsignedBigInteger('minimum_commitment_fee')->default(0);
            $table->unsignedSmallInteger('commitment_months')->default(0);
            $table->json('policy_items')->nullable();
            $table->json('usage_instructions')->nullable();
            $table->json('priority_privileges')->nullable();
            $table->text('renewal_instruction')->nullable();
            $table->text('balance_check_instruction')->nullable();
            $table->text('activation_note')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['eligible_sim_type', 'is_active']);
        });

        Schema::table('sims', function (Blueprint $table) {
            $table->foreignId('service_package_id')
                ->nullable()
                ->after('number_patterns')
                ->constrained('service_packages')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('sims', function (Blueprint $table) {
            $table->dropConstrainedForeignId('service_package_id');
        });

        Schema::dropIfExists('service_packages');
    }
};
