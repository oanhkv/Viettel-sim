<?php

namespace App\Http\Controllers;

use App\Models\SupportConversation;
use App\Models\User;
use App\Notifications\NewSupportMessageNotification;
use App\Services\AutoReplyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class ChatWidgetController extends Controller
{
    private const SESSION_KEY = 'support.widget_conversation_uuid';

    public function session(Request $request): JsonResponse
    {
        $conversation = $this->conversationFor($request);

        return response()->json([
            'active' => (bool) $conversation,
            'conversation' => $conversation ? $this->conversationPayload($conversation) : null,
            'user' => $request->user()?->only(['name', 'email', 'phone']),
        ]);
    }

    public function start(Request $request, AutoReplyService $autoReply): JsonResponse
    {
        $rules = [
            'message' => ['required', 'string', 'max:2000'],
            'subject' => ['nullable', 'string', 'max:180'],
        ];
        if (! $request->user()) {
            $rules += [
                'customer_name' => ['required', 'string', 'max:100'],
                'customer_email' => ['required', 'email', 'max:255'],
                'customer_phone' => ['nullable', 'regex:/^(0[3-9])[0-9]{8}$/'],
            ];
        }
        $data = $request->validate($rules);
        $user = $request->user();

        $conversation = SupportConversation::create([
            'uuid' => Str::uuid(),
            'user_id' => $user?->id,
            'subject' => $data['subject'] ?? 'Tư vấn trực tuyến',
            'customer_name' => $user?->name ?? $data['customer_name'],
            'customer_email' => $user?->email ?? $data['customer_email'],
            'customer_phone' => $user?->phone ?? ($data['customer_phone'] ?? null),
            'channel' => 'live_chat',
            'status' => 'open',
            'priority' => 'normal',
            'last_message_at' => now(),
        ]);
        $message = $conversation->messages()->create([
            'user_id' => $user?->id,
            'sender_type' => 'customer',
            'message' => $data['message'],
        ]);
        $request->session()->put(self::SESSION_KEY, $conversation->uuid);
        $this->notifyStaff($conversation, $message);
        $autoReply->reply($conversation, $data['message'], true);

        return response()->json([
            'message' => 'Tin nhắn đã được gửi.',
            'conversation' => $this->conversationPayload($conversation->fresh()),
        ], 201);
    }

    public function messages(Request $request): JsonResponse
    {
        $conversation = $this->requireConversation($request);
        $afterId = max(0, $request->integer('after_id'));
        $messages = $conversation->messages()
            ->where('is_internal', false)
            ->when($afterId, fn ($query) => $query->where('id', '>', $afterId))
            ->get();
        if ($request->boolean('mark_read', true)) {
            $conversation->messages()->where('sender_type', 'staff')->whereNull('read_at')->update(['read_at' => now()]);
        }

        return response()->json([
            'messages' => $messages->map(fn ($message) => $this->messagePayload($message))->values(),
            'status' => $conversation->status,
        ]);
    }

    public function send(Request $request, AutoReplyService $autoReply): JsonResponse
    {
        $conversation = $this->requireConversation($request);
        $data = $request->validate(['message' => ['required', 'string', 'max:2000']]);
        $message = $conversation->messages()->create([
            'user_id' => $request->user()?->id,
            'sender_type' => 'customer',
            'message' => $data['message'],
        ]);
        $conversation->update(['status' => 'open', 'last_message_at' => now()]);
        $this->notifyStaff($conversation, $message);
        $autoReply->reply($conversation, $data['message']);

        return response()->json([
            'message' => 'Tin nhắn đã được gửi.',
            'messages' => $conversation->messages()->where('id', '>=', $message->id)->where('is_internal', false)->get()
                ->map(fn ($item) => $this->messagePayload($item))->values(),
        ]);
    }

    private function conversationFor(Request $request): ?SupportConversation
    {
        if ($request->user()) {
            return $request->user()->supportConversations()
                ->whereIn('status', ['open', 'pending'])
                ->latest('last_message_at')
                ->first();
        }

        $uuid = $request->session()->get(self::SESSION_KEY);

        return $uuid ? SupportConversation::where('uuid', $uuid)->first() : null;
    }

    private function requireConversation(Request $request): SupportConversation
    {
        $conversation = $this->conversationFor($request);
        abort_unless($conversation, 404, 'Không tìm thấy cuộc hội thoại.');

        return $conversation;
    }

    private function notifyStaff(SupportConversation $conversation, $message): void
    {
        $staff = $conversation->assignee
            ? collect([$conversation->assignee])
            : User::query()->get()->filter(fn (User $user) => $user->hasPermission('support.view'));
        Notification::send($staff, new NewSupportMessageNotification($conversation, $message));
    }

    private function conversationPayload(SupportConversation $conversation): array
    {
        return [
            'uuid' => $conversation->uuid,
            'subject' => $conversation->subject,
            'status' => $conversation->status,
            'unread_count' => $conversation->messages()
                ->where('sender_type', 'staff')
                ->whereNull('read_at')
                ->count(),
            'messages' => $conversation->messages()->where('is_internal', false)->get()
                ->map(fn ($message) => $this->messagePayload($message))->values(),
        ];
    }

    private function messagePayload($message): array
    {
        return [
            'id' => $message->id,
            'sender_type' => $message->sender_type,
            'message' => $message->message,
            'time' => $message->created_at->format('H:i'),
            'created_at' => $message->created_at->toIso8601String(),
        ];
    }
}
