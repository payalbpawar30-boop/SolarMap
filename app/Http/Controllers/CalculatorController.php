<?php

namespace App\Http\Controllers;

use App\Mail\CalculationReportMail;
use App\Models\Calculation;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class CalculatorController extends Controller
{
    // Constants used for the ROI estimation model
    const COST_PER_KW = 55000;      // Installation cost per kW (currency units)
    const CO2_PER_KWH = 0.82;       // kg of CO2 avoided per kWh generated
    const DAYS_PER_YEAR = 365;

    public function index()
    {
        $cities = City::orderBy('city_name')->get();

        return view('calculator.index', compact('cities'));
    }

    public function calculate(Request $request)
    {
        $validated = $request->validate([
            'city_id' => 'required|exists:cities,id',
            'monthly_bill' => 'required|numeric|min:1|max:1000000',
            'roof_area' => 'required|numeric|min:10|max:100000',
            'electricity_rate' => 'required|numeric|min:0.1|max:100',
            'panel_efficiency' => 'required|numeric|min:5|max:25',
            'email' => 'nullable|email',
        ]);

        $city = City::findOrFail($validated['city_id']);

        // ---- Core solar estimation formulas ----
        // 1 kW of solar panels needs roughly 100 sq. ft. of roof area
        $maxCapacityByRoof = $validated['roof_area'] / 100;

        // Estimated monthly consumption in kWh from the bill
        $monthlyUnits = $validated['monthly_bill'] / $validated['electricity_rate'];

        // Required system size (kW) to offset consumption, adjusted by panel efficiency
        $efficiencyFactor = $validated['panel_efficiency'] / 20; // 20% treated as baseline
        $requiredCapacity = ($monthlyUnits / (self::DAYS_PER_YEAR / 12) / (float) $city->average_sunlight) / max($efficiencyFactor, 0.1);

        $systemSize = round(min($requiredCapacity, $maxCapacityByRoof), 2);
        $systemSize = max($systemSize, 0.5);

        $installationCost = round($systemSize * self::COST_PER_KW, 2);

        $annualGenerationKwh = $systemSize * (float) $city->average_sunlight * self::DAYS_PER_YEAR * $efficiencyFactor;
        $annualSavings = round($annualGenerationKwh * $validated['electricity_rate'], 2);
        $monthlySavings = round($annualSavings / 12, 2);

        $co2Reduction = round($annualGenerationKwh * self::CO2_PER_KWH, 2);

        $paybackPeriod = $annualSavings > 0 ? round($installationCost / $annualSavings, 2) : 0;

        // 20-year ROI: (total savings over 20 years - cost) / cost * 100
        $totalSavings20yr = $annualSavings * 20;
        $roi = $installationCost > 0 ? round((($totalSavings20yr - $installationCost) / $installationCost) * 100, 2) : 0;

        $calculation = Calculation::create([
            'user_id' => Auth::id(),
            'city_id' => $city->id,
            'monthly_bill' => $validated['monthly_bill'],
            'roof_area' => $validated['roof_area'],
            'electricity_rate' => $validated['electricity_rate'],
            'panel_efficiency' => $validated['panel_efficiency'],
            'system_size' => $systemSize,
            'installation_cost' => $installationCost,
            'annual_savings' => $annualSavings,
            'monthly_savings' => $monthlySavings,
            'co2_reduction' => $co2Reduction,
            'roi' => $roi,
            'payback_period' => $paybackPeriod,
        ]);

        if (! empty($validated['email'])) {
            try {
                Mail::to($validated['email'])->send(new CalculationReportMail($calculation));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return view('calculator.result', compact('calculation'));
    }

    public function emailReport(Request $request, Calculation $calculation)
    {
        $request->validate(['email' => 'required|email']);

        Mail::to($request->email)->send(new CalculationReportMail($calculation));

        return back()->with('status', 'Report emailed successfully to ' . $request->email);
    }

    public function myCalculations()
    {
        $calculations = Calculation::with('city')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('calculator.mine', compact('calculations'));
    }
}
