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
        'working_status',
        'description',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function borrowerGroups()
    {
        return $this->belongsToMany(BorrowerGroup::class)->withTimestamps();
    }

    public function collaterals()
    {
        return $this->hasMany(Collateral::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function collectionTransactions()
    {
        return $this->hasMany(CollectionTransaction::class);
    }
}
