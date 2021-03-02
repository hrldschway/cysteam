<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralInventory extends Model
{
    use HasFactory;

    public function source()
    {
        return $this->morphTo();
    }
}
