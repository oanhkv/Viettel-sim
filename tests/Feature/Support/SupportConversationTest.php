<?php

namespace Tests\Feature\Support;

use App\Models\SupportConversation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupportConversationTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_only_open_and_reply_to_their_own_conversation(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $conversation = SupportConversation::factory()->for($owner)->create();
        $conversation->messages()->create(['user_id' => $owner->id, 'sender_type' => 'customer', 'message' => 'Cần hỗ trợ']);

        $this->actingAs($owner)->get(route('account.support.show', $conversation))->assertOk();
        $this->actingAs($other)->get(route('account.support.show', $conversation))->assertForbidden();
        $this->actingAs($owner)->post(route('account.support.reply', $conversation), ['message' => 'Xin cập nhật giúp tôi'])->assertRedirect();
        $this->assertDatabaseHas('support_messages', ['support_conversation_id' => $conversation->id, 'message' => 'Xin cập nhật giúp tôi']);
    }
}
