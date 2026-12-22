<?php

namespace Tests\Feature\Account;

use App\Models\Address;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileAddressTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_update_profile_avatar_and_password(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['password' => 'Password123']);

        $this->actingAs($user)->put(route('account.profile.update'), [
            'name' => 'Nguyễn Khách Hàng',
            'email' => 'khachhang@example.com',
            'phone' => '0987654321',
            'date_of_birth' => '1995-05-12',
            'avatar' => UploadedFile::fake()->image('avatar.jpg'),
        ])->assertRedirect();

        $user->refresh();
        $this->assertSame('Nguyễn Khách Hàng', $user->name);
        Storage::disk('public')->assertExists($user->avatar);

        $this->actingAs($user)->put(route('account.password.update'), [
            'current_password' => 'Password123',
            'password' => 'NewPassword456',
            'password_confirmation' => 'NewPassword456',
        ])->assertRedirect();
        $this->assertTrue(Hash::check('NewPassword456', $user->fresh()->password));
    }

    public function test_customer_can_manage_only_their_own_addresses(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $foreignAddress = Address::factory()->for($other)->create();

        $payload = [
            'recipient_name' => 'Nguyễn Khách Hàng',
            'phone' => '0987654321',
            'province' => 'TP. Hồ Chí Minh',
            'district' => 'Quận 1',
            'ward' => 'Phường Bến Nghé',
            'address_line' => '123 Nguyễn Huệ',
            'is_default' => true,
        ];

        $this->actingAs($user)->post(route('account.addresses.store'), $payload)->assertRedirect();
        $address = $user->addresses()->firstOrFail();
        $this->assertTrue($address->is_default);

        $this->actingAs($user)->put(route('account.addresses.update', $foreignAddress), $payload)->assertForbidden();
        $this->actingAs($user)->delete(route('account.addresses.destroy', $foreignAddress))->assertForbidden();
        $this->actingAs($user)->delete(route('account.addresses.destroy', $address))->assertRedirect();
        $this->assertDatabaseMissing('addresses', ['id' => $address->id]);
    }
}
