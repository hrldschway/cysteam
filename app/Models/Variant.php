<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Variant extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'name', 'acronym'
    ];

    public function itemVariants() {
        return $this->hasMany(ItemVariant::class);
    }
}
