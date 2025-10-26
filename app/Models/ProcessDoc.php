<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcessDoc extends Model
{
    use HasFactory;

    protected $fillable = [
      'id',
      'doc_number',
      'stock_transaction_out_id',
      'date',
      'store_id',
      'total_materials_amount',
      'total_items_amount',
      'other_cost_amount',
      'notes',
      'state',
      'user_ins',
      'user_upd',
    ];
}
