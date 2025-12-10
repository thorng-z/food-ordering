<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Food;


class FoodController extends Controller
{
   public function index(){
        $foods = Food::all('category')->get();
        return view('Foods', compact('foods'));
    }

}
