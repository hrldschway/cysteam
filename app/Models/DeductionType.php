<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeductionType extends Model
{
    use HasFactory;

    protected $fillable = [
        'title'
    ];

    public function scopeSearchDeductionTypes($query, $search = '')
    {
        return $query->where('title', 'LIKE', '%' . $search . '%');
    }

    public function deductions()
    {
        return $this->hasMany(Deduction::class);
    }
}
