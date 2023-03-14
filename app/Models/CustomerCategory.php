<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class CustomerCategory extends Model
{
    use HasFactory, SoftDeletes, Loggable;

    protected $fillable = [
        'category'
    ];

    public function customers($searchQuery = '')
    {
        return $this->hasMany(Customer::class)->where(function ($query) use ($searchQuery) {
            $query->where('personnel_name', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('name', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('company', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('details', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('street', 'LIKE', '%' . $searchQuery . '%')
                                ->orWhere('contact_number', 'LIKE', '%' . $searchQuery . '%')
                                    ->orWhere('email', 'LIKE', '%' . $searchQuery . '%');
        });
    }

    public function scopeSearchCustomerCategories($query, $search = '')
    {
        return $query->where(function($query) use($search) {
                    $query->where('category', 'LIKE', '%' . $search . '%');
                });
    }
}
