@extends('layouts.admin')

@section('title', 'Employee Dashboard')

@section('breadcrumb-items')
<li class="breadcrumb-item">
  <a class="text-muted">Employee Dashboard</a>
</li>
@endsection

@section('content')
<div class="row mt-30 m-auto container-2">
    <div class="payroll">
        <a class="nav-link py-10 rounded mb-3 payroll-card" href="{{ route('employees.index') }}">
            <img src="{{ asset('images/svg/employee-icon.svg') }}" class="h-20 w-20" />
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center payroll-card__text">
                Employee
            </span>
        </a>

        <a class="nav-link py-10 rounded mb-3 payroll-card" href="{{ route('employeeRates.index') }}">
            <img src="{{ asset('images/svg/rate.png') }}" class="h-20 w-20" />
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center payroll-card__text">
                Employee Rate
            </span>
        </a>

        <a class="nav-link py-10 rounded mb-3 payroll-card" href="{{ route('employeeBenefitTypes.index') }}">
            <img src="{{ asset('images/svg/benefit.svg') }}" class="h-20 w-20" />
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center payroll-card__text">
                Employee Benefit Type
            </span>
        </a>

        <a class="nav-link py-10 rounded mb-3 payroll-card" href="{{ route('departments.index') }}">
            <img src="{{ asset('images/svg/department.svg') }}" class="h-20 w-20" />
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center payroll-card__text">
                Department
            </span>
        </a>
    
        <a class="nav-link py-10 rounded mb-3 payroll-card" href="{{ route('payrolls.index') }}">
            <img src="{{ asset('images/svg/payroll.png') }}" class="h-20 w-20" />
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center payroll-card__text">
                Payroll
            </span>
        </a>
    
        <a class="nav-link py-10 rounded mb-3 payroll-card" href="{{ route('employeeShifts.index') }}">
            <img src="{{ asset('images/svg/calendar.svg') }}" class="h-20 w-20" />
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center payroll-card__text">
                Employee Shift
            </span>
        </a>
    
        <a class="nav-link py-10 rounded mb-3 payroll-card" href="{{ route('employeeShiftHolidays.index') }}">
            <img src="{{ asset('images/svg/holiday.svg') }}" class="h-20 w-20" />
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center payroll-card__text">
                Holiday Rate
            </span>
        </a>

        <a class="nav-link py-10 rounded mb-3 payroll-card" href="{{ route('overtimes.index') }}">
            <img src="{{ asset('images/svg/overtime.svg') }}" class="h-20 w-20" />
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center payroll-card__text">
                Overtime
            </span>
        </a>

        <a class="nav-link py-10 rounded mb-3 payroll-card" href="{{ route('teams.index') }}">
            <img src="{{ asset('images/svg/team.svg') }}" class="h-20 w-20" />
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center payroll-card__text">
                Team
            </span>
        </a>

        <a class="nav-link py-10 rounded mb-3 payroll-card" href="{{ route('employeeAllowances.index') }}">
            <img src="{{ asset('images/svg/allowance.png') }}" class="h-20 w-20" />
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center payroll-card__text">
                Allowance
            </span>
        </a>

        <a class="nav-link py-10 rounded mb-3 payroll-card" href="{{ route('cashAdvances.index') }}">
            <img src="{{ asset('images/svg/cash_advances.png') }}" class="h-20 w-20" />
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center payroll-card__text">
                Cash Advance
            </span>
        </a>

        <a class="nav-link py-10 rounded mb-3 payroll-card" href="{{ route('employeeLoans.index') }}">
            <img src="{{ asset('images/svg/loan.png') }}" class="h-20 w-20" />
            <span class="nav-text font-size-lg py-2 font-weight-bolder text-center payroll-card__text">
                Loan
            </span>
        </a>
        
    </div>

</div>
@endsection
