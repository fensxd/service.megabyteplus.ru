<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class B2bLead extends Model
{
//    protected $fillable = ['company', 'company_inn', 'company_kpp', 'company_address', 'name', 'phone'];

    protected $fillable = [
        'company',
        'company_inn',
        'company_kpp',
        'company_address',
        'name',
        'phone',
        'from_calculator',
        'app_type',
        'tariff_name',
        'tariff_terms',
        'tariff_price',
        'is_annual',
        'has_platform',
        'licenses_seats',
        'status',
        'manager_comment',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'from_calculator' => 'boolean',
            'is_annual' => 'boolean',
            'has_platform' => 'boolean',
            'licenses_seats' => 'integer',
            'processed_at' => 'datetime',
        ];
    }
}
