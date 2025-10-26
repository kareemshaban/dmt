<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnSales extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'bill_number',
        'sales_id', //original invoice id
        'date',
        'store_id',
        'client_id',
        'notes',
        'net',
        'state',
        'total_items_qnt',
        'user_ins',
        'user_upd'
    ];
}
