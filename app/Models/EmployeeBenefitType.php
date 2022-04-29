<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class EmployeeBenefitType extends Model
{
    use HasFactory, Loggable;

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

    public function employeeBenefits()
    {
        return $this->hasMany(EmployeeBenefit::class);
    }
    
    public function payable()
    {
        return $this->morphOne(Payable::class, 'partner');
    }

    public function employeeLoans()
    {
        return $this->hasMany(EmployeeLoan::class);
    }
}
