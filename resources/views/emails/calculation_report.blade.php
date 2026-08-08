<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; background: #f4f8f6; color: #222; margin:0; padding:0; }
    .wrap { max-width: 600px; margin: 0 auto; background: #fff; }
    .header { background: linear-gradient(135deg,#0b3d2e,#1f9d55); color:#fff; padding: 24px; text-align:center; }
    .content { padding: 24px; }
    table { width:100%; border-collapse: collapse; margin-top: 16px; }
    td { padding: 10px; border-bottom: 1px solid #eee; }
    .label { color:#666; }
    .value { font-weight:bold; text-align:right; }
    .footer { text-align:center; padding: 16px; font-size:12px; color:#999; }
</style>
</head>
<body>
<div class="wrap">
    <div class="header">
        <h2>☀️ SolarMap ROI Report</h2>
        <p>Your personalized solar savings estimate</p>
    </div>
    <div class="content">
        <p>Hello,</p>
        <p>Here is your solar rooftop savings report for <strong>{{ $calculation->city->city_name }}</strong>:</p>
        <table>
            <tr><td class="label">Recommended Solar Capacity</td><td class="value">{{ $calculation->system_size }} kW</td></tr>
            <tr><td class="label">Installation Cost</td><td class="value">₹{{ number_format($calculation->installation_cost) }}</td></tr>
            <tr><td class="label">Annual Savings</td><td class="value">₹{{ number_format($calculation->annual_savings) }}</td></tr>
            <tr><td class="label">Monthly Savings</td><td class="value">₹{{ number_format($calculation->monthly_savings) }}</td></tr>
            <tr><td class="label">CO₂ Reduction / Year</td><td class="value">{{ number_format($calculation->co2_reduction) }} kg</td></tr>
            <tr><td class="label">Payback Period</td><td class="value">{{ $calculation->payback_period }} years</td></tr>
            <tr><td class="label">20-Year ROI</td><td class="value">{{ $calculation->roi }}%</td></tr>
        </table>
        <p style="margin-top:20px;">Ready to take the next step? Visit SolarMap to find a certified installer near you.</p>
    </div>
    <div class="footer">&copy; {{ date('Y') }} SolarMap. All rights reserved.</div>
</div>
</body>
</html>
