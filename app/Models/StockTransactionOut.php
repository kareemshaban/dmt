<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockTransactionOut extends Model
{
    use HasFactory;

    protected $fillable = [
      'id',
      'bill_number',
      'date',
      'store_id',
      'state',
      'isProcessed',
      'notes',
      'user_ins',
      'user_upd'
    ];
}
