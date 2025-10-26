<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcessDocMaterials extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'process_id',
        'material_id',
        'quantity',
        'price',
        'total',
        'user_ins',
        'user_upd',
    ];
}
