<?php

namespace App\Models;

use App\Models\Presenters\DisbursementPresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Disbursement extends Model
{
    use DisbursementPresenter;
    use HasFactory, Loggable;

    protected $fillable = [
        'partner_type',
        'partner_id',
        'user_id',
        'payable_transaction_id',
        'particulars',
        'amount',
        'transaction',
        'reference',
        'mode_of_payment',
        'bank_name',
        'check_number',
    ];

        /**
     * Local scope for searching items.
     *
     * @param  $query
     * @param  string $search
     * @return void
     */
    public function scopeSearchDisbursements($query, $search = '')
    {
        return $query->where(function($query) use($search) {
            $query->where('particulars', 'LIKE', '%' . $search . '%')
                ->orWhereHasMorph('partner', 
                    [Employee::class, Supplier::class, Customer::class], 
                        function ($query, $type) use ($search) {
                            if ($type == Employee::class) {
                                $query = $query->where('first_name', 'LIKE', '%' . $search . '%')
                                    ->orWhere('middle_name', 'LIKE', '%' . $search . '%')
                                    ->orWhere('last_name', 'LIKE', '%' . $search . '%');
                            }

                            if ($type == Supplier::class) {
                                $query = $query->where('name', 'LIKE', '%' . $search . '%');
                            }

                            if ($type == Customer::class) {
                                $query = $query->where('company', 'LIKE', '%' . $search . '%')
                                    ->orWhere('personnel_name', 'LIKE', '%' . $search . '%')
                                    ->orWhere('extension_name', 'LIKE', '%' . $search . '%');
                            }
                        });

            });
    }

    public function partner()
    {
        return $this->morphTo();
    }

    public function payableTransaction()
    {
        return $this->belongsTo(PayableTransaction::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
