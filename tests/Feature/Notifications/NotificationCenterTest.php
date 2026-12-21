<?php

namespace Tests\Feature\Notifications;

use App\Models\Order;
use App\Models\User;
use App\Notifications\OrderStatusChangedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationCenterTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_and_mark_database_notification_as_read(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create();
        $user->notify(new OrderStatusChangedNotification($order));
        $notification = $user->notifications()->firstOrFail();

        $this->actingAs($user)->get(route('account.notifications.index'))->assertOk()->assertSee($order->order_code);
        $this->actingAs($user)->patch(route('account.notifications.read', $notification))->assertRedirect();
        $this->assertNotNull($notification->fresh()->read_at);
    }
}
