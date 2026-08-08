<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Installer;
use Illuminate\Http\Request;

class InstallerAdminController extends Controller
{
    public function index()
    {
        $installers = Installer::with('city')->latest()->paginate(10);

        return view('admin.installers.index', compact('installers'));
    }

    public function create()
    {
        $cities = City::orderBy('city_name')->get();

        return view('admin.installers.create', compact('cities'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateInstaller($request);

        Installer::create($validated);

        return redirect()->route('admin.installers.index')->with('status', 'Installer added successfully.');
    }

    public function edit(Installer $installer)
    {
        $cities = City::orderBy('city_name')->get();

        return view('admin.installers.edit', compact('installer', 'cities'));
    }

    public function update(Request $request, Installer $installer)
    {
        $validated = $this->validateInstaller($request);

        $installer->update($validated);

        return redirect()->route('admin.installers.index')->with('status', 'Installer updated successfully.');
    }

    public function destroy(Installer $installer)
    {
        $installer->delete();

        return back()->with('status', 'Installer deleted successfully.');
    }

    private function validateInstaller(Request $request): array
    {
        return $request->validate([
            'company_name' => 'required|string|max:255',
            'city_id' => 'required|exists:cities,id',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:255',
            'rating' => 'required|numeric|min:0|max:5',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);
    }
}
