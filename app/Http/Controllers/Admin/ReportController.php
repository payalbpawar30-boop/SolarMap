<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Calculation;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $calculations = Calculation::with(['user', 'city'])
            ->when($request->city_id, fn ($q) => $q->where('city_id', $request->city_id))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.reports.index', compact('calculations'));
    }
}
