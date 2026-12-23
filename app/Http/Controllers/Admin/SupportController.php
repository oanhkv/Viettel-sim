<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportConversation;
use App\Models\User;
use App\Notifications\NewSupportMessageNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function index(Request $request): View
    {
        $conversations = SupportConversation::with('assignee:id,name')->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))->when($request->filled('priority'), fn ($q) => $q->where('priority', $request->string('priority')))->latest('last_message_at')->paginate(20)->withQueryString();

        return view('admin.support.index', compact('conversations'));
    }

    public function show(SupportConversation $conversation): View
    {
        $conversation->messages()->where('sender_type', 'customer')->whereNull('read_at')->update(['read_at' => now()]);
        $staff = User::query()->get()->filter(fn (User $user) => $user->hasPermission('support.reply'));
        $matchedUser = User::query()
            ->where('email', $conversation->customer_email)
            ->when(
                $conversation->customer_phone,
                fn ($query) => $query->orWhere('phone', $conversation->customer_phone)
            )
            ->first();

        return view('admin.support.show', [
            'conversation' => $conversation->load(['messages.user:id,name', 'assignee:id,name']),
            'staff' => $staff,
            'matchedUser' => $matchedUser,
        ]);
    }

    public function messages(Request $request, SupportConversation $conversation): JsonResponse
    {
        $conversation->messages()->where('sender_type', 'customer')->whereNull('read_at')->update(['read_at' => now()]);
        $messages = $conversation->messages()
            ->with('user:id,name')
            ->where('id', '>', max(0, $request->integer('after_id')))
            ->get()
            ->map(fn ($message) => [
                'id' => $message->id,
                'sender_type' => $message->sender_type,
                'sender_name' => $message->user?->name,
                'message' => $message->message,
                'is_internal' => $message->is_internal,
                'time' => $message->created_at->format('d/m H:i'),
            ]);

        return response()->json(['messages' => $messages, 'status' => $conversation->status]);
    }

    public function update(Request $request, SupportConversation $conversation): RedirectResponse
    {
        $data = $request->validate(['assigned_to' => ['nullable', 'exists:users,id'], 'status' => ['required', 'in:open,pending,resolved,closed'], 'priority' => ['required', 'in:low,normal,high,urgent']]);
        $conversation->update($data);

        return back()->with('success', 'Phiếu hỗ trợ đã được cập nhật.');
    }

    public function reply(Request $request, SupportConversation $conversation): RedirectResponse
    {
        $data = $request->validate(['message' => ['required', 'string', 'max:5000'], 'is_internal' => ['nullable', 'boolean']]);
        $message = $conversation->messages()->create(['user_id' => $request->user()->id, 'sender_type' => 'staff', 'message' => $data['message'], 'is_internal' => $request->boolean('is_internal')]);
        $conversation->update(['assigned_to' => $conversation->assigned_to ?: $request->user()->id, 'status' => $request->boolean('is_internal') ? $conversation->status : 'pending', 'last_message_at' => now()]);
        if (! $request->boolean('is_internal') && $conversation->user) {
            $conversation->user->notify(new NewSupportMessageNotification($conversation, $message));
        }

        return back()->with('success', $request->boolean('is_internal') ? 'Đã lưu ghi chú nội bộ.' : 'Đã gửi phản hồi cho khách hàng.');
    }
}
