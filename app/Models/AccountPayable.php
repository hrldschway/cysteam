<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountPayable extends Model
{
    use HasFactory;

    protected $fillable = [
        'partner_type',
        'partner_id',
        'amount',
        'due_date_at',
        'reference',
        'remarks'
    ];

    public function partner()
    {
        return $this->morphTo();
    }
}
