<?php

namespace Tests\Feature\Notifications;

use App\Models\Order;
use App\Models\User;
use App\Notifications\NewOrderNotification;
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

    public function test_customer_and_admin_notifications_are_kept_in_separate_centers(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create();
        $order = Order::factory()->for($customer)->create();

        $admin->notify(new NewOrderNotification($order));
        $customer->notify(new OrderStatusChangedNotification($order));

        $this->actingAs($customer)
            ->get(route('account.notifications.index'))
            ->assertOk()
            ->assertSee('Đơn '.$order->order_code.' đã cập nhật')
            ->assertDontSee('Đơn hàng mới '.$order->order_code);

        $this->actingAs($admin)
            ->get(route('admin.notifications.index'))
            ->assertOk()
            ->assertSee('Đơn hàng mới '.$order->order_code)
            ->assertDontSee('Đơn '.$order->order_code.' đã cập nhật');
    }

    public function test_notification_can_only_be_opened_from_its_correct_area(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create();
        $admin->notify(new NewOrderNotification($order));
        $notification = $admin->notifications()->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('account.notifications.read', $notification))
            ->assertForbidden();

        $this->actingAs($admin)
            ->patch(route('admin.notifications.read', $notification))
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertNotNull($notification->fresh()->read_at);
    }
}
