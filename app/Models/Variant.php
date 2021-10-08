<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Variant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'price', 'acronym'
    ];

    public function itemVariants() {
        return $this->hasMany(ItemVariant::class);
    }
}
