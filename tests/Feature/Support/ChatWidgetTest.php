<?php

namespace Tests\Feature\Support;

use App\Models\AuditLog;
use App\Models\SupportConversation;
use App\Models\User;
use App\Notifications\NewSupportMessageNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ChatWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_start_chat_receive_auto_reply_and_continue_conversation(): void
    {
        Notification::fake();
        $admin = User::factory()->admin()->create();

        $response = $this->postJson(route('chat.start'), [
            'customer_name' => 'Nguyễn An',
            'customer_email' => 'an@example.com',
            'customer_phone' => '0987654321',
            'message' => 'Tôi muốn hỏi giá SIM số đẹp',
        ]);

        $response->assertCreated()->assertJsonPath('conversation.status', 'open');
        $conversation = SupportConversation::firstOrFail();
        $this->assertCount(2, $conversation->messages);
        $this->assertSame('customer', $conversation->messages->first()->sender_type);
        $this->assertSame('staff', $conversation->messages->last()->sender_type);
        Notification::assertSentTo($admin, NewSupportMessageNotification::class);

        $this->postJson(route('chat.send'), ['message' => 'Giao hàng mất bao lâu?'])
            ->assertOk()
            ->assertJsonPath('message', 'Tin nhắn đã được gửi.');
        $this->assertDatabaseHas('support_messages', ['support_conversation_id' => $conversation->id, 'message' => 'Giao hàng mất bao lâu?']);
    }

    public function test_authenticated_customer_chat_is_attached_to_their_account(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->actingAs($user)->postJson(route('chat.start'), [
            'message' => 'Tôi cần hỗ trợ eSIM',
        ])->assertCreated();

        $this->assertDatabaseHas('support_conversations', [
            'user_id' => $user->id,
            'customer_email' => $user->email,
            'channel' => 'live_chat',
        ]);
    }

    public function test_guest_receives_and_uses_password_reset_link_in_chat_without_logging_in(): void
    {
        Notification::fake();
        config(['app.url' => 'https://demo.example']);
        $customer = User::factory()->create([
            'name' => 'Oanh Vũ',
            'email' => 'oanh@example.com',
            'phone' => '0981000001',
        ]);
        $admin = User::factory()->admin()->create();

        $this->postJson(route('chat.start'), [
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'customer_phone' => $customer->phone,
            'message' => 'Tôi quên mật khẩu và cần hỗ trợ khôi phục tài khoản.',
        ])->assertCreated();
        $conversation = SupportConversation::firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.support.password-reset', $conversation))
            ->assertRedirect()
            ->assertSessionHas('success', fn (string $message): bool => str_contains($message, 'không cần đăng nhập'));

        Auth::logout();
        $payload = $this->getJson(route('chat.session'))
            ->assertOk()
            ->assertJsonPath('active', true)
            ->json('conversation');

        $resetMessage = collect($payload['messages'])
            ->first(fn (array $message): bool => str_contains($message['message'], '/dat-lai-mat-khau/'));
        $this->assertNotNull($resetMessage);
        preg_match('#https://demo\.example/dat-lai-mat-khau/[^\s]+#', $resetMessage['message'], $matches);
        $url = $matches[0];
        $token = basename(parse_url($url, PHP_URL_PATH));
        parse_str(parse_url($url, PHP_URL_QUERY), $query);

        $this->post(route('password.store'), [
            'token' => $token,
            'email' => $query['email'],
            'password' => 'MatKhauMoi123',
            'password_confirmation' => 'MatKhauMoi123',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('MatKhauMoi123', $customer->fresh()->password));
        $audit = AuditLog::query()->where('action', 'password_reset_link_sent_via_support')->firstOrFail();
        $this->assertSame('support_chat', $audit->new_values['delivery']);
        $this->assertStringNotContainsString($token, json_encode($audit->toArray(), JSON_THROW_ON_ERROR));
    }
}
