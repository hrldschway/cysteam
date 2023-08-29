<?php

namespace App\Models\Presenters;

use App\Models\AssetMaintenance;
use App\Models\CompanyDetail;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\EmployeeBenefitType;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

trait PayablePresenter
{
    public function getPartnerNameAttribute(): ?string
    {
        $partnerName = null;
        switch ($this->partner_type) {
            case Customer::class:
                $partnerName = DB::table('customers as c')
                    ->selectRaw("COALESCE(c.name, CONCAT(c.first_name, ' ', c.middle_name, ' ', c.last_name)) as partner_name")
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
            case EmployeeBenefitType::class:
                $partnerName = DB::table('employee_benefit_types as ebt')
                    ->select('ebt.name')
                    ->where('ebt.id', $this->partner_id)
                    ->pluck('name')->first();
                break;
            case CompanyDetail::class:
                $partnerName = DB::table('company_details as cd')
                    ->select('cd.content')
                    ->where('cd.id', $this->partner_id)
                    ->pluck('content')->first();
                break;
            case AssetMaintenance::class:
                $partnerName = DB::table('asset_maintenances as am')
                    ->select('am.description')
                    ->where('am.id', $this->partner_id)
                    ->pluck('description')->first();
                break;
        }
        return $partnerName;
    }
}
