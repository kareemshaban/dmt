<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesDetails extends Model
{
    use HasFactory;

    protected $fillable = [
      'id',
      'bill_id',
      'date',
      'item_id',
      'serial_number',
      'warranty',
      'quantity',
      'price',
      'total',
      'returnedQuantity',
      'user_ins',
      'user_upd',
      'available_quantity'
    ];
}
