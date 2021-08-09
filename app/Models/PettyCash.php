<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PettyCash extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'budget_amount',
        'running_balance',
        'description',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function scopeSearchPettyCashes($query, $searchQuery)
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->where('description', 'LIKE' , '%' . $searchQuery . '%')
                ->orWhereHas('employee', function ($query) use ($searchQuery) {
                    $query->where('first_name', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('last_name', 'LIKE', '%' . $searchQuery . '%');
                });
        });
    }

    public function disbursements()
    {
        return $this->belongsToMany(Disbursement::class)->withTimestamps();
    }
}
