<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetShopManagerCrew extends Model
{
    protected $table = 'b0837_crew';

    protected $fillable = ['phone_no', 'skill_name', 'overtime_ok', 'badge_code', 'crew_note', 'hourly_rate'];

    protected $casts = ['overtime_ok' => 'boolean', 'hourly_rate' => 'decimal:2'];
}
