<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Installer;
use Illuminate\Http\Request;

class InstallerController extends Controller
{
    public function index(Request $request)
    {
        $installers = Installer::with('city')
            ->search($request->q)
            ->inCity($request->city_id)
            ->minRating($request->rating)
            ->maxPrice($request->price)
            ->orderByDesc('rating')
            ->paginate(9)
            ->withQueryString();

        $cities = City::orderBy('city_name')->get();

        return view('installers.index', compact('installers', 'cities'));
    }

    public function show(Installer $installer)
    {
        $installer->load('city');
        $related = Installer::where('city_id', $installer->city_id)
            ->where('id', '!=', $installer->id)
            ->take(3)
            ->get();

        return view('installers.show', compact('installer', 'related'));
    }
}
