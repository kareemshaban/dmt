<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sales extends Model
{
    use HasFactory;

    protected $fillable = [
      'id',
      'bill_type', // 0 cash 1 credit
      'bill_number',
      'date',
      'client_id',
      'store_id',
      'total',
      'discount',
      'shipping',
      'net',
      'notes',
      'state',
      'isReturned',
      'total_returned_amount',
      'total_items_qnt',
      'discount_percent',
      'user_ins',
      'user_upd'
    ];
}
