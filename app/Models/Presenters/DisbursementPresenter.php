<?php

namespace App\Models\Presenters;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

trait DisbursementPresenter
{
    public function getPartnerNameAttribute(): ?string
    {
        $partnerName = null;
        switch ($this->partner_type) {
            case Customer::class:
                $partnerName = DB::table('customers as c')
                    ->selectRaw("COALESCE(c.name, CONCAT(c.company)) as partner_name")
                    ->where('c.id', $this->partner_id)
                    ->pluck('partner_name')->first();
                break;
            case Employee::class:
                $partnerName = DB::table('employees as e')
                    ->selectRaw("CONCAT_WS(' ', e.first_name, e.middle_name, e.last_name) as partner_name")
                    ->where('e.id', $this->partner_id)
                    ->pluck('partner_name')->first();
                break;
            case Supplier::class:
                $partnerName = DB::table('suppliers as s')
                    ->select('s.name')
                    ->where('s.id', $this->partner_id)
                    ->pluck('name')->first();
                break;
        }
        return $partnerName;
    }
}
