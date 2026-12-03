<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetShopManagerRecord extends Model
{
    protected $table = 'b0837_record';

    protected $fillable = ['job_title', 'booked_for', 'qty_done', 'money_amount', 'window_start', 'tax_amount'];

    protected $casts = ['booked_for' => 'datetime', 'money_amount' => 'decimal:2', 'window_start' => 'datetime', 'tax_amount' => 'decimal:2'];
}
