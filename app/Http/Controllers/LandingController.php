<?php

namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Offer;
use App\Models\Slider;

class LandingController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $menus = Menu::with('category')->get();
        $offers = Offer::all();
        $sliders = Slider::all();

        return view('index', compact('categories', 'menus', 'offers', 'sliders'));
    }
}