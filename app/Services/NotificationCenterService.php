<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Collection;

class NotificationCenterService
{
    public const CUSTOMER = 'customer';

    public const ADMIN = 'admin';

    public function query(User $user, string $area): Builder
    {
        return $user->notifications()
            ->where('data->audience', $area)
            ->getQuery();
    }

    /**
     * @return array{
     *     unread: Collection<int, DatabaseNotification>,
     *     read: Collection<int, DatabaseNotification>,
     *     unread_count: int
     * }
     */
    public function dropdown(User $user, string $area): array
    {
        $query = $this->query($user, $area);

        return [
            'unread' => (clone $query)->whereNull('read_at')->latest()->limit(6)->get(),
            'read' => (clone $query)->whereNotNull('read_at')->latest()->limit(6)->get(),
            'unread_count' => (clone $query)->whereNull('read_at')->count(),
        ];
    }

    public function belongsTo(User $user, DatabaseNotification $notification, string $area): bool
    {
        return (int) $notification->notifiable_id === (int) $user->id
            && $notification->notifiable_type === $user->getMorphClass()
            && data_get($notification->data, 'audience') === $area;
    }
}
