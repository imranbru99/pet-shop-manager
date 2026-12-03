<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetShopManagerParty extends Model
{
    protected $table = 'b0837_party';

    protected $fillable = ['account_name', 'contact_name', 'quantity_count', 'window_start', 'tax_amount', 'balance_due'];

    protected $casts = ['window_start' => 'datetime', 'tax_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
