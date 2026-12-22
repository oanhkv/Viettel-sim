<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddressRequest;
use App\Models\Address;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    public function index(Request $request): View
    {
        return view('account.addresses', [
            'addresses' => $request->user()->addresses()->orderByDesc('is_default')->latest()->get(),
        ]);
    }

    public function store(AddressRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $user = $request->user();
            $isDefault = $request->boolean('is_default') || ! $user->addresses()->exists();
            if ($isDefault) {
                $user->addresses()->update(['is_default' => false]);
            }
            $user->addresses()->create([...$request->validated(), 'is_default' => $isDefault]);
        });

        return back()->with('success', 'Đã thêm địa chỉ nhận hàng.');
    }

    public function update(AddressRequest $request, Address $address): RedirectResponse
    {
        $this->ensureOwner($request, $address);
        DB::transaction(function () use ($request, $address): void {
            $isDefault = $request->boolean('is_default');
            if ($isDefault) {
                $request->user()->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
            }
            $address->update([...$request->validated(), 'is_default' => $isDefault || $address->is_default]);
        });

        return back()->with('success', 'Địa chỉ đã được cập nhật.');
    }

    public function destroy(Request $request, Address $address): RedirectResponse
    {
        $this->ensureOwner($request, $address);
        $wasDefault = $address->is_default;
        $address->delete();
        if ($wasDefault) {
            $request->user()->addresses()->latest()->first()?->update(['is_default' => true]);
        }

        return back()->with('success', 'Đã xóa địa chỉ nhận hàng.');
    }

    private function ensureOwner(Request $request, Address $address): void
    {
        abort_unless($address->user_id === $request->user()->id, 403);
    }
}
