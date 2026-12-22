<?php

namespace Tests\Feature\Account;

use App\Enums\UserStatus;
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
}
