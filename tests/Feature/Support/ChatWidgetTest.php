<?php

namespace Tests\Feature\Support;

use App\Models\SupportConversation;
use App\Models\User;
use App\Notifications\NewSupportMessageNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
