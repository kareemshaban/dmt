<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Items extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'code',
        'name',
        'unit_id',
        'barcode',
        'category_id',
        'cost',
        'price',
        'sku',
        'img',
        'details',
        'user_ins',
        'user_upd',

        ];
}
