<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ManualJournalEntry extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'manual_journal_id',
        'chart_of_account_id',
        'partner_id',
        'partner_type',
        'debit',
        'credit',
        'description'
    ]; 
    
    protected $appends = [
        'partner_name',
    ];

    public function scopeSearchManualJournalEntries($query, $search = '')
    {
        if ($search) {
            $query->whereHasMorph('partner', [Customer::class, Supplier::class, Employee::class], function ($relationQuery, $morphType) use ($search) {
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
        } else {
            $query->whereHas('partner')
                ->orWhereNull('partner_id')
                ->orWhereNull('partner_type');
        }

        return $query->orWhereHas('chartOfAccount', function ($query) use ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%')
                ->orWhere('code', 'LIKE', '%' . $search . '%');
        });
    }

    public function manualJournal()
    {
        return $this->belongsTo(ManualJournal::class);
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }

    public function partner()
    {
        return $this->morphTo('partner');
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
}
