<?php

namespace App\Models\Presenters;

use Illuminate\Support\Str;

trait EmployeePresenter
{
    public function getFullNameAttribute()
    {
        $fullName = Str::of(Str::title($this->first_name))->append(Str::title($this->middle_name))
            ->append(Str::title($this->last_name));
        return preg_replace('/([a-z])([A-Z])/s', '$1 $2', $fullName);
    }

    public function getTotalAllowanceAttribute()
    {
        return $this->employeeAllowances()
            ->selectRaw('SUM(amount) as amount')->sum('amount');
    }
}
