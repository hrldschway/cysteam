<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeBenefitType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    public function scopeSearchEmployeeBenefitTypes($query, $search = '')
    {
        $query->where(function ($query) use ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%')
                    ->orWhere('description', 'LIKE', '%' . $search . '%');
        });
    }

    public function employeeBenefit()
    {
        return $this->hasMany(EmployeeBenefit::class);
    }
}
