<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    protected $fillable = [
        'city_name',
        'average_sunlight',
    ];

    protected function casts(): array
    {
        return [
            'average_sunlight' => 'decimal:2',
        ];
    }

    public function installers()
    {
        return $this->hasMany(Installer::class);
    }

    public function calculations()
    {
        return $this->hasMany(Calculation::class);
    }
}
