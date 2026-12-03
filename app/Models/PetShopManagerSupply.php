<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetShopManagerSupply extends Model
{
    protected $table = 'b0837_supply';

    protected $fillable = ['warehouse_name', 'pack_qty', 'lead_days', 'preferred', 'min_order', 'contract_until'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
