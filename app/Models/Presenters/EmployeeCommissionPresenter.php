<?php

namespace App\Models\Presenters;

use App\Models\Employee;
use App\Models\Salesperson;
use App\Models\Team;
use App\Models\User;

trait EmployeeCommissionPresenter
{
    public function getNameAttribute(): string
    {
        $name = '';
        
        switch ($this->source_type) {
            case User::class:
                    $user = User::find($this->source_id);
                    $name = $user->name;
                break;
            case Team::class:
                    $team = Team::find($this->source_id);
                    $name = $team->name;
                break;
            case Salesperson::class:
                    $salesperson = Salesperson::find($this->source_id);
                    $name = $salesperson->user->name;
                break;
            case Employee::class:
                    $employee = Employee::find($this->source_id);
                    $name = $employee->full_name;
                break;
        }

        return $name;
    }
}
