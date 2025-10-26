<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RetuenPurchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'bill_number',
        'purchase_id', //original invoice id
        'date',
        'store_id',
        'supplier_id',
        'notes',
        'net',
        'state',
        'user_ins',
        'user_upd'
    ];
}
