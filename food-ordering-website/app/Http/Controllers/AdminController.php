<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Food;
use App\Models\Category;
use App\Models\Order;

class AdminController extends Controller
{
    // Admin dashboard
    public function dashboard()
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'totalFoods' => Food::count(),
            'totalOrders' => Order::count(),
            'pendingOrders' => Order::where('status', 'pending')->count(),
        ]);
    }

    /* ===================== CATEGORIES ===================== */

    public function categories()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        Category::create([
            'name' => $request->name
        ]);

        return back()->with('success', 'Category created successfully');
    }

    public function deleteCategory($id)
    {
        Category::findOrFail($id)->delete();
        return back()->with('success', 'Category deleted');
    }

    /* ===================== FOODS ===================== */

    public function foods()
    {
        $foods = Food::with('category')->get();
        $categories = Category::all();

        return view('admin.foods.index', compact('foods', 'categories'));
    }

    public function storeFood(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required',
            'image' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $imagePath = $request->file('image')
            ? $request->file('image')->store('foods', 'public')
            : null;

        Food::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'image' => $imagePath,
        ]);

        return back()->with('success', 'Food added successfully');
    }

    public function deleteFood($id)
    {
        Food::findOrFail($id)->delete();
        return back()->with('success', 'Food deleted');
    }

    /* ===================== ORDERS ===================== */

    public function orders()
    {
        $orders = Order::with('user')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,preparing,delivered,cancelled'
        ]);

        Order::where('id', $id)->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Order status updated');
    }
}
