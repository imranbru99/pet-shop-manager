<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetShopManagerCash extends Model
{
    protected $table = 'b0837_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'currency_code', 'due_on', 'net_amount', 'paid_amount'];

    protected $casts = ['receipt_sent' => 'boolean', 'due_on' => 'date', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
