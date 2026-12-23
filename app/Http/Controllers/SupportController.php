<?php

namespace App\Http\Controllers;

use App\Models\SupportConversation;
use App\Models\User;
use App\Notifications\NewSupportMessageNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class SupportController extends Controller
{
    public function create(Request $request): View
    {
        $isPasswordRecovery = $request->string('topic')->toString() === 'password-recovery';

        return view('support.create', [
            'user' => $request->user(),
            'defaults' => [
                'subject' => $isPasswordRecovery ? 'Hỗ trợ khôi phục tài khoản' : '',
                'message' => $isPasswordRecovery
                    ? 'Tôi quên mật khẩu hoặc không còn truy cập được email đăng ký. Vui lòng hướng dẫn tôi xác minh tài khoản và nhận liên kết đặt lại mật khẩu.'
                    : '',
            ],
            'isPasswordRecovery' => $isPasswordRecovery,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:180'], 'customer_name' => ['required', 'string', 'max:100'],
            'customer_email' => ['required', 'email', 'max:255'], 'customer_phone' => ['nullable', 'string', 'max:15'],
            'message' => ['required', 'string', 'max:5000'],
        ]);
        $conversation = SupportConversation::create([
            'uuid' => Str::uuid(), 'user_id' => $request->user()?->id, 'subject' => $validated['subject'],
            'customer_name' => $validated['customer_name'], 'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'] ?? null, 'channel' => 'web', 'status' => 'open',
            'priority' => 'normal', 'last_message_at' => now(),
        ]);
        $message = $conversation->messages()->create([
            'user_id' => $request->user()?->id, 'sender_type' => 'customer', 'message' => $validated['message'],
        ]);
        $staff = User::query()->get()->filter(fn ($user) => $user->hasPermission('support.view'));
        Notification::send($staff, new NewSupportMessageNotification($conversation, $message));

        return $request->user()
            ? redirect()->route('account.support.show', $conversation)->with('success', 'Yêu cầu hỗ trợ đã được tiếp nhận.')
            : redirect()->route('support.create')->with('success', 'Yêu cầu đã được gửi. Mã hỗ trợ: '.Str::upper(Str::substr($conversation->uuid, 0, 8)));
    }

    public function index(Request $request): View
    {
        return view('account.support.index', ['conversations' => $request->user()->supportConversations()->latest('last_message_at')->paginate(15)]);
    }

    public function show(Request $request, SupportConversation $conversation): View
    {
        abort_unless($conversation->user_id === $request->user()->id, 403);
        $conversation->messages()->where('sender_type', 'staff')->whereNull('read_at')->update(['read_at' => now()]);

        return view('account.support.show', ['conversation' => $conversation->load(['messages.user:id,name', 'assignee:id,name'])]);
    }

    public function reply(Request $request, SupportConversation $conversation): RedirectResponse
    {
        abort_unless($conversation->user_id === $request->user()->id, 403);
        $validated = $request->validate(['message' => ['required', 'string', 'max:5000']]);
        $message = $conversation->messages()->create(['user_id' => $request->user()->id, 'sender_type' => 'customer', 'message' => $validated['message']]);
        $conversation->update(['status' => 'open', 'last_message_at' => now()]);
        if ($conversation->assignee) {
            $conversation->assignee->notify(new NewSupportMessageNotification($conversation, $message));
        }

        return back()->with('success', 'Tin nhắn đã được gửi.');
    }
}
