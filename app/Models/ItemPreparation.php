<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemPreparation extends Model
{
    use HasFactory;

    protected $fillable = [
        'source_id',
        'source_type',
        'is_done',
    ];

    public function source()
    {
        return $this->morphTo();
    }
}
