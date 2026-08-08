<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Calculation;
use App\Models\Installer;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalCalculations = Calculation::count();
        $totalInstallers = Installer::count();

        $recentActivities = Calculation::with(['user', 'city'])
            ->latest()
            ->take(8)
            ->get();

        $recentUsers = User::latest()->take(5)->get();

        $monthlyStats = Calculation::select(
            DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
            DB::raw('count(*) as total')
        )
            ->groupBy('month')
            ->orderBy('month')
            ->take(12)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalCalculations',
            'totalInstallers',
            'recentActivities',
            'recentUsers',
            'monthlyStats'
        ));
    }
}
