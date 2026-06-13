<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $primaryKey = 'customer_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'customer_id',
        'user_id',
        'full_name',
        'phone',
        'email',
        'address',
        'house_number',
        'passport_photo',
        'document_file'
    ];

    public function waterMeter()
{
    return $this->hasOne(WaterMeter::class, 'customer_id', 'customer_id');
}
}
