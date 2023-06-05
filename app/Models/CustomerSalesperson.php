<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerSalesperson extends Model
{
    public $table = 'customer_salesperson';
    use HasFactory, SoftDeletes;

	public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

	public function salesperson()
    {
        return $this->belongsTo(Salesperson::class);
    }
}
