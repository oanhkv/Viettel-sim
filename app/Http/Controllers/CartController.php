<?php

namespace App\Http\Controllers;

use App\Models\Sim;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CartController extends Controller
{
    public function index(CartService $cart): View
    {
        return view('cart.index', ['items' => $cart->items(), 'subtotal' => $cart->subtotal()]);
    }

    public function store(Sim $sim, CartService $cart): RedirectResponse
    {
        if (! $cart->add($sim)) {
            return back()->with('error', 'SIM này hiện không còn sẵn sàng để đặt mua.');
        }

        return back()->with('success', 'Đã thêm SIM '.$sim->phone_number.' vào giỏ hàng.');
    }

    public function destroy(Sim $sim, CartService $cart): RedirectResponse
    {
        $cart->remove($sim);

        return back()->with('success', 'Đã xóa SIM khỏi giỏ hàng.');
    }

    public function clear(CartService $cart): RedirectResponse
    {
        $cart->clear();

        return redirect()->route('cart.index')->with('success', 'Đã xóa toàn bộ SIM khỏi giỏ hàng.');
    }
}
