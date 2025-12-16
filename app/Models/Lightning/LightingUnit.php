<?php

namespace App\Models\Lightning;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LightingUnit extends Model
{
    protected $table = 'lighting_units';

    protected $fillable = [
        'id',
        'current_lux',
        'lamp_status',
        'mode',
        'schedule_active',
        'last_schedule_check',
        'updated_at'
    ];

    public function settings()
    {
        return $this->hasOne(LightingSetting::class, 'unit_id', 'id');
    }
}


