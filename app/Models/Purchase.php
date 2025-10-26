<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
      'id',
      'bill_number',
      'date',
      'store_id',
      'supplier_id',
      'notes',
      'total',
      'discount',
      'net',
      'paid',
      'remain',
      'state',
      'isReturned',
      'total_returned_amount',
      'total_items_qnt',
      'discount_percent',
      'user_ins',
      'user_upd'
    ];
}
