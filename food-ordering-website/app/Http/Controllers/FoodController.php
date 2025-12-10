<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Food;


class FoodController extends Controller
{
   public function index(){
        $foods = Food::with('category')->get();
        return view('foods.index', compact('foods'));
    }

}
