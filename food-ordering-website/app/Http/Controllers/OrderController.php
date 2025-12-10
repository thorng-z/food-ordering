<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = Cart::where('user_id', auth()->id())->get();
        $total = $cart->sum(fn($item) => $item->food->price * $item->quantity);

        Order::create([
            'user_id' => auth()->id(),
            'total_price' => $total
        ]);

        Cart::where('user_id', auth()->id())->delete();

        return redirect()->route('orders')->with('success', 'Order placed!');
    }

}
