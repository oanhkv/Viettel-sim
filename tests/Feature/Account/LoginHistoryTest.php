<?php

namespace Tests\Feature\Account;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class LoginHistoryTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_successful_and_failed_logins_are_recorded(): void
    {
        $user = User::factory()->create(['email' => 'customer@example.com']);

        $this->withHeader('User-Agent', 'Mozilla/5.0 (Windows NT 10.0) Chrome/120.0')
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'sai-mat-khau',
            ])
            ->assertInvalid(['email']);

        $this->assertDatabaseHas('login_histories', [
            'user_id' => $user->id,
            'email' => $user->email,
            'status' => 'failed',
            'browser' => 'Google Chrome',
            'platform' => 'Windows',
        ]);

        $this->withHeader('User-Agent', 'Mozilla/5.0 (iPhone) Version/17.0 Mobile Safari/604.1')
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'password',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('login_histories', [
            'user_id' => $user->id,
            'status' => 'success',
            'device' => 'Điện thoại',
            'browser' => 'Safari',
        ]);
    }

    public function test_customer_only_sees_their_own_login_history(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $user->loginHistories()->create([
            'email' => $user->email,
            'status' => 'success',
            'ip_address' => '10.0.0.1',
            'logged_in_at' => now(),
        ]);
        $other->loginHistories()->create([
            'email' => $other->email,
            'status' => 'success',
            'ip_address' => '10.0.0.2',
            'logged_in_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('account.login-history'))
            ->assertOk()
            ->assertSee('10.0.0.1')
            ->assertDontSee('10.0.0.2');
    }
}
