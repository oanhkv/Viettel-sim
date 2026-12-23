<?php

namespace Tests\Feature\Account;

use App\Enums\UserStatus;
use App\Models\AuditLog;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_reset_password_once_with_emailed_link(): void
    {
        Notification::fake();
        config(['app.url' => 'https://demo.example']);
        $user = User::factory()->create();
        $this->get(route('login'))->assertSee(route('password.request'));
        $this->get(route('password.request'))->assertOk();
        $this->post(route('password.email'), ['email' => $user->email])->assertSessionHas('reset_status');

        $url = null;
        Notification::assertSentTo($user, ResetPasswordNotification::class, function ($notification) use ($user, &$url): bool {
            $mail = $notification->toMail($user);
            $url = $mail->viewData['url'];
            $this->assertStringContainsString('Đặt lại mật khẩu', (string) $mail->render());

            return true;
        });
        $this->assertStringStartsWith('https://demo.example/dat-lai-mat-khau/', $url);
        $token = basename(parse_url($url, PHP_URL_PATH));
        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))->assertOk()->assertSee($user->email);

        $data = ['token' => $token, 'email' => $user->email, 'password' => 'MatKhauMoi123', 'password_confirmation' => 'MatKhauMoi123'];
        $this->post(route('password.store'), $data)->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('MatKhauMoi123', $user->fresh()->password));
        $this->post(route('password.store'), $data)->assertSessionHasErrors('email');
    }

    public function test_response_does_not_reveal_unknown_or_locked_accounts(): void
    {
        Notification::fake();
        $locked = User::factory()->create(['status' => UserStatus::Locked]);
        $active = User::factory()->create();
        $messages = collect(['khong-co@example.com', $locked->email, $active->email])->map(function (string $email) {
            $this->post(route('password.email'), ['email' => $email])->assertSessionHasNoErrors();

            return session('reset_status');
        });

        $this->assertCount(1, $messages->unique());
        Notification::assertNotSentTo($locked, ResetPasswordNotification::class);
        Notification::assertCount(1);
    }

    public function test_missing_mail_setup_is_reported(): void
    {
        config(['mail.default' => 'log']);
        $this->from(route('password.request'))->followingRedirects()
            ->post(route('password.email'), ['email' => 'ai-do@example.com'])
            ->assertSee('chưa cài đặt gửi email');
    }

    public function test_expired_link_and_weak_password_are_rejected(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);
        $data = ['token' => $token, 'email' => $user->email, 'password' => 'abc', 'password_confirmation' => 'abc'];
        $this->post(route('password.store'), $data)->assertSessionHasErrors('password');

        $this->travel(61)->minutes();
        $data['password'] = $data['password_confirmation'] = 'MatKhauMoi123';
        $this->post(route('password.store'), $data)->assertSessionHasErrors('email');
        $this->assertFalse(Hash::check('MatKhauMoi123', $user->fresh()->password));
    }

    public function test_admin_can_create_a_one_time_recovery_link_after_identity_verification(): void
    {
        config(['mail.default' => 'log', 'app.url' => 'https://demo.example']);
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.users.password-reset', $customer));

        $response->assertRedirect();
        $response->assertSessionHas('admin_password_reset_url');
        $url = $response->getSession()->get('admin_password_reset_url');
        $this->assertStringStartsWith('https://demo.example/dat-lai-mat-khau/', $url);

        $token = basename(parse_url($url, PHP_URL_PATH));
        parse_str(parse_url($url, PHP_URL_QUERY), $query);
        $credentials = [
            'token' => $token,
            'email' => $query['email'],
            'password' => 'MatKhauMoi123',
            'password_confirmation' => 'MatKhauMoi123',
        ];

        $this->post(route('logout'));
        $this->post(route('password.store'), $credentials)->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('MatKhauMoi123', $customer->fresh()->password));
        $this->post(route('password.store'), $credentials)->assertSessionHasErrors('email');

        $audit = AuditLog::query()->where('action', 'password_reset_link_created')->firstOrFail();
        $this->assertSame($admin->id, $audit->user_id);
        $this->assertSame($customer->id, $audit->auditable_id);
        $this->assertSame(['delivery' => 'secure_copy'], $audit->new_values);
        $this->assertStringNotContainsString($token, json_encode($audit->toArray(), JSON_THROW_ON_ERROR));
    }

    public function test_admin_reset_action_emails_active_account_when_mail_is_configured(): void
    {
        Notification::fake();
        config(['mail.default' => 'array']);
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.users.password-reset', $customer))
            ->assertSessionHas('success')
            ->assertSessionMissing('admin_password_reset_url');

        Notification::assertSentTo($customer, ResetPasswordNotification::class);
    }

    public function test_locked_account_and_unauthorized_customer_cannot_use_admin_recovery(): void
    {
        config(['mail.default' => 'log']);
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create();
        $locked = User::factory()->create(['status' => UserStatus::Locked]);

        $this->actingAs($admin)
            ->post(route('admin.users.password-reset', $locked))
            ->assertUnprocessable();

        $this->actingAs($customer)
            ->post(route('admin.users.password-reset', User::factory()->create()))
            ->assertForbidden();
    }

    public function test_forgot_password_page_offers_prefilled_support_fallback(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Chat với hỗ trợ')
            ->assertSee(route('support.create', ['topic' => 'password-recovery']));

        $this->get(route('support.create', ['topic' => 'password-recovery']))
            ->assertOk()
            ->assertSee('Hỗ trợ khôi phục tài khoản')
            ->assertSee('Tôi quên mật khẩu hoặc không còn truy cập được email đăng ký.');
    }
}
