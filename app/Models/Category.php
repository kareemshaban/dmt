<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
      'id',
      'parent_id',
      'code',
      'name',
      'description',
      'user_ins',
      'user_upd',
    ];


    // 👇 One category belongs to a parent
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // 👇 One category can have many children
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // 👇 Optional recursive parent relationship
    public function parentRecursive()
    {
        return $this->parent()->with('parentRecursive');
    }
}
