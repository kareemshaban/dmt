<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcessDocItems extends Model
{
    use HasFactory;

    protected $fillable = [
      'id',
      'process_id',
      'item_id',
      'quantity',
      'cost',
      'price',
      'service',
      'total',
      'notes',
      'user_ins',
      'user_upd',
    ];
}
