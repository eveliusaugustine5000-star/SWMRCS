<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaterMeter extends Model
{
    protected $fillable = [
        'customer_id',
        'meter_number',
        'region_code',
        'district_code',
        'meter_status'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($meter) {

            $last = self::orderBy('id', 'desc')->first();

            $next = $last ? $last->id + 1 : 1;

            $meter->meter_number =
                'DSM-ILA-WM-2026-' . str_pad($next, 4, '0', STR_PAD_LEFT);
        });
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }
}
