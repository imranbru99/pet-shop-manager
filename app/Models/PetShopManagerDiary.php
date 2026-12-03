<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetShopManagerDiary extends Model
{
    protected $table = 'b0837_diary';

    protected $fillable = ['owner_name', 'closed_flag', 'entry_body', 'witness_name', 'minutes_spent', 'public_flag'];

    protected $casts = ['closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
