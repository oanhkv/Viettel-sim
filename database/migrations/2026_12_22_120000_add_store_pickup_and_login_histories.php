<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('warehouses', function (Blueprint $table) {
            $table->string('province', 100)->nullable()->after('address');
            $table->string('district', 100)->nullable()->after('province');
            $table->decimal('latitude', 10, 7)->nullable()->after('district');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->string('opening_hours', 100)->nullable()->after('longitude');
            $table->boolean('is_pickup_point')->default(true)->after('opening_hours');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('delivery_method', 20)->default('shipping')->after('fulfillment_type');
            $table->foreignId('pickup_warehouse_id')->nullable()->after('address_line')
                ->constrained('warehouses')->nullOnDelete();
            $table->index(['delivery_method', 'created_at']);
        });

        Schema::create('login_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('email');
            $table->string('status', 20);
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('device', 60)->nullable();
            $table->string('browser', 80)->nullable();
            $table->string('platform', 80)->nullable();
            $table->timestamp('logged_in_at');
            $table->timestamps();

            $table->index(['user_id', 'logged_in_at']);
            $table->index(['email', 'logged_in_at']);
            $table->index(['status', 'logged_in_at']);
        });

        $locations = [
            'KHO-HCM01' => ['Cửa hàng Viettel Quận 10', 'TP. Hồ Chí Minh', 'Quận 10', 10.7769000, 106.6810000],
            'KHO-HN01' => ['Cửa hàng Viettel Ba Đình', 'Hà Nội', 'Ba Đình', 21.0314000, 105.8237000],
            'KHO-DN01' => ['Cửa hàng Viettel Hải Châu', 'Đà Nẵng', 'Hải Châu', 16.0678000, 108.2208000],
        ];

        foreach ($locations as $code => [$name, $province, $district, $latitude, $longitude]) {
            DB::table('warehouses')->where('code', $code)->update([
                'name' => $name,
                'province' => $province,
                'district' => $district,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'opening_hours' => '08:00–20:00, Thứ Hai–Chủ nhật',
                'is_pickup_point' => true,
            ]);
        }

        DB::table('orders')->where('fulfillment_type', 'esim')->update(['delivery_method' => 'digital']);
    }

    public function down(): void
    {
        Schema::dropIfExists('login_histories');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['delivery_method', 'created_at']);
            $table->dropConstrainedForeignId('pickup_warehouse_id');
            $table->dropColumn('delivery_method');
        });

        Schema::table('warehouses', function (Blueprint $table) {
            $table->dropColumn([
                'province', 'district', 'latitude', 'longitude', 'opening_hours', 'is_pickup_point',
            ]);
        });
    }
};
