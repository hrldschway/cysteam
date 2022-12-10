<?php

namespace App\Models;

use App\Models\Presenters\BorrowerPresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrower extends Model
{
    use BorrowerPresenter;
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'mobile_number',
        'email',
        'landline_number',
        'date_of_birth',
        'working_status',
        'description',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function borrowerApplications()
    {
        return $this->hasMany(BorrowerApplication::class);
    }

    public function collaterals()
    {
        return $this->hasMany(Collateral::class);
    }
}
