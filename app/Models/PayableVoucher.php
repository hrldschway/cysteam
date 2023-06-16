<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PayableVoucher extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'partner_id',
        'partner_type',
        'bank_name',
        'check_number',
        'reference',
        'date',
        'particulars',
        'total_debit',
        'total_credit',
        'remarks',
        'prepared_by',
        'reviewed_by',
        'approved_by',
        'user_id'
    ];

    protected $appends = [
        'partner_name',
    ];

    public function scopeSearchPayableVouchers($query, $search = '')
    {
        return $query->where(function ($query) use ($search) {
            return $query->whereHasMorph('partner', [Customer::class, Supplier::class, Employee::class], function ($relationQuery, $morphType) use ($search) {
                switch ($morphType) {
                    case Customer::class:
                    case Supplier::class:
                            $relationQuery->where('name', 'LIKE', '%' . $search . '%');
                        break;
                    case Employee::class:
                            $relationQuery->where(function ($q) use ($search) {
                                $q->where(function ($innerQ) use ($search) {
                                    $innerQ->where('first_name', 'LIKE', "%$search%")
                                        ->orWhere('last_name', 'LIKE', "%$search%");
                                })
                                ->orWhere(function ($innerQ) use ($search) {
                                    $innerQ->where('middle_name', 'LIKE', "%$search%")
                                        ->whereNotNull('middle_name');
                                })
                                ->orWhereRaw("CONCAT(first_name, ' ', middle_name, ' ', last_name) LIKE '%$search%'")
                                ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE '%$search%'");
                            });
                        break;
                }
            });
        })->orWhere('reference', 'LIKE', '%' . $search . '%')
            ->orWhere('particulars', 'LIKE', '%' . $search . '%');
    }

    public function getPartnerNameAttribute()
    {
        switch ($this->partner_type) {
            case Customer::class:
                    $customer = Customer::find($this->partner_id);
                    return $customer->name;
                break;
            case Supplier::class:
                    $supplier = Supplier::find($this->partner_id);
                    return $supplier->name;
                break;
            case Employee::class:
                    $employee = Employee::find($this->partner_id);
                    return $employee->full_name;
                break;
        }
    }

    public function payableVoucherTransactions()
    {
        return $this->hasMany(PayableVoucherTransaction::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function partner()
    {
        return $this->morphTo('partner');
    }

    public function files()
    {
        return $this->morphMany(File::class, 'file');
    }
}
