<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'meals' => Meal::with('category')->latest()->get(),
            'categories' => Category::all()
        ]);
    }

    public function category($id)
    {
        return view('home', [
            'meals' => Meal::where('category_id', $id)->get(),
            'categories' => Category::all()
        ]);
    }
}
