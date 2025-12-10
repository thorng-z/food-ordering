<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;

class CartController extends Controller
{
    public function add($id)
    {
        Cart::create([
            'user_id' => auth()->id(),
            'food_id' => $id,
            'quantity' => 1
        ]);

        return back()->with('success', 'Added to cart');
    }

}
