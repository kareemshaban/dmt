<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;
    protected $fillable = [
      'id',
      'type',
      'name',
      'phone',
      'mobile',
      'address',
      'user_ins',
      'user_upd',
    ];
}
