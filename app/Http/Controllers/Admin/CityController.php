<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::withCount('installers')->orderBy('city_name')->paginate(10);

        return view('admin.cities.index', compact('cities'));
    }

    public function create()
    {
        return view('admin.cities.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'city_name' => 'required|string|max:255|unique:cities,city_name',
            'average_sunlight' => 'required|numeric|min:1|max:12',
        ]);

        City::create($validated);

        return redirect()->route('admin.cities.index')->with('status', 'City added successfully.');
    }

    public function edit(City $city)
    {
        return view('admin.cities.edit', compact('city'));
    }

    public function update(Request $request, City $city)
    {
        $validated = $request->validate([
            'city_name' => 'required|string|max:255|unique:cities,city_name,' . $city->id,
            'average_sunlight' => 'required|numeric|min:1|max:12',
        ]);

        $city->update($validated);

        return redirect()->route('admin.cities.index')->with('status', 'City updated successfully.');
    }

    public function destroy(City $city)
    {
        $city->delete();

        return back()->with('status', 'City deleted successfully.');
    }
}
