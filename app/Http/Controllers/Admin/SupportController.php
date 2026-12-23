<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\SupportConversation;
use App\Models\User;
use App\Notifications\NewSupportMessageNotification;
use App\Services\PasswordRecoveryService;
use App\Support\AuditLogger;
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
        $matchedUser = $this->matchedUserFor($conversation);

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

    public function sendPasswordReset(
        Request $request,
        SupportConversation $conversation,
        PasswordRecoveryService $passwordRecovery,
        AuditLogger $auditLogger
    ): RedirectResponse {
        $user = $this->matchedUserFor($conversation);

        abort_unless($user, 422, 'Không tìm thấy tài khoản khớp với email hoặc số điện thoại của khách hàng.');
        abort_unless(
            $user->status === UserStatus::Active,
            422,
            'Chỉ có thể khôi phục mật khẩu cho tài khoản đang hoạt động.'
        );

        $recovery = $passwordRecovery->createLink($user);
        $minutes = (int) config('auth.passwords.users.expire');
        $message = $conversation->messages()->create([
            'user_id' => $request->user()->id,
            'sender_type' => 'staff',
            'message' => implode("\n\n", [
                "Xin chào {$conversation->customer_name}, tài khoản của bạn đã được xác minh.",
                "Vui lòng mở liên kết dưới đây để tự tạo mật khẩu mới. Liên kết có hiệu lực {$minutes} phút và chỉ dùng được một lần:",
                $recovery['url'],
                'Không chia sẻ liên kết này, mật khẩu hoặc mã OTP cho bất kỳ ai.',
            ]),
        ]);
        $conversation->update([
            'assigned_to' => $conversation->assigned_to ?: $request->user()->id,
            'status' => 'pending',
            'last_message_at' => now(),
        ]);

        $auditLogger->log(
            $request,
            'password_reset_link_sent_via_support',
            $user,
            newValues: [
                'delivery' => 'support_chat',
                'conversation_id' => $conversation->id,
                'message_id' => $message->id,
            ]
        );

        return back()->with(
            'success',
            'Đã gửi liên kết đặt lại mật khẩu vào cuộc trò chuyện. Khách hàng không cần đăng nhập để nhận liên kết.'
        );
    }

    private function matchedUserFor(SupportConversation $conversation): ?User
    {
        return User::query()
            ->where('email', $conversation->customer_email)
            ->when(
                $conversation->customer_phone,
                fn ($query) => $query->orWhere('phone', $conversation->customer_phone)
            )
            ->first();
    }
}
