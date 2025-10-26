<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnSalesDetails extends Model
{
    use HasFactory;

      protected $fillable = [
        'id',
        'bill_id',
        'item_id',
        'quantity',
        'price',
        'total',
        'original_qnt'
    ];
}
