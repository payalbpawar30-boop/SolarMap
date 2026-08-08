<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Installer;

class HomeController extends Controller
{
    public function index()
    {
        $citiesCount = City::count();
        $installersCount = Installer::count();
        $featuredInstallers = Installer::with('city')->orderByDesc('rating')->take(3)->get();

        return view('home', compact('citiesCount', 'installersCount', 'featuredInstallers'));
    }

    public function about()
    {
        return view('about');
    }
}
