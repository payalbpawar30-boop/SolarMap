<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calculations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('city_id')->constrained()->cascadeOnDelete();
            $table->decimal('monthly_bill', 10, 2);
            $table->decimal('roof_area', 10, 2);
            $table->decimal('electricity_rate', 8, 2)->default(0.00);
            $table->decimal('panel_efficiency', 5, 2)->default(20.00);
            $table->decimal('system_size', 8, 2)->comment('kW');
            $table->decimal('installation_cost', 12, 2);
            $table->decimal('annual_savings', 12, 2);
            $table->decimal('monthly_savings', 10, 2);
            $table->decimal('co2_reduction', 10, 2)->comment('kg per year');
            $table->decimal('roi', 6, 2)->comment('percentage');
            $table->decimal('payback_period', 6, 2)->comment('years');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calculations');
    }
};
