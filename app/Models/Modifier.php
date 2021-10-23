<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modifier extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function modifierItems()
    {
        return $this->hasMany(ModifierItem::class);
    }

    public function items()
    {
        return $this->belongsToMany(Item::class)->withTimestamps();
    }
}
