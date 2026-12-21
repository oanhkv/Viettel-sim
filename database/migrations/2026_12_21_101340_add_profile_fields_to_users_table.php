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
        Schema::table('users', function (Blueprint $table) {
            $table->string('code', 20)->nullable()->unique()->after('id');
            $table->string('phone', 15)->nullable()->unique()->after('email');
            $table->string('avatar')->nullable()->after('phone');
            $table->date('date_of_birth')->nullable()->after('avatar');
            $table->string('role', 20)->default('customer')->after('password');
            $table->string('status', 20)->default('active')->after('role');
            $table->string('department')->nullable()->after('status');
            $table->string('position')->nullable()->after('department');
            $table->date('hired_at')->nullable()->after('position');
            $table->timestamp('last_login_at')->nullable()->after('hired_at');

            $table->index(['role', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role', 'status']);
            $table->dropUnique(['code']);
            $table->dropUnique(['phone']);
            $table->dropColumn([
                'code',
                'phone',
                'avatar',
                'date_of_birth',
                'role',
                'status',
                'department',
                'position',
                'hired_at',
                'last_login_at',
            ]);
        });
    }
};
