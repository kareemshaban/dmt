<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BoxCatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'date',
        'bill_number',
        'catch_type',
        'amount',
        'safe_id',
        'notes',
        'state',
        'user_ins',
        'user_upd',
    ];
}
