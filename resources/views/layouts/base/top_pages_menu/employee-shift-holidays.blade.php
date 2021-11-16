<!--begin::Header Menu-->
<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
    <ul class="menu-nav">
        @can('employees_access')
            <li class="menu-item  menu-item-active">
                <a href="{{ route('employees.index') }}" class="menu-link">
                    <span class="menu-text">Employee</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan
        
        @can('employee_rates_access')
            <li class="menu-item">
                <a href="{{ route('employeeRates.index') }}" class="menu-link">
                    <span class="menu-text">Employee Rate</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan

        @can('employee_benefit_types_access')
            <li class="menu-item">
                <a href="{{ route('employeeBenefitTypes.index') }}" class="menu-link">
                    <span class="menu-text">Employee Benefit Type</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan

        @can('employee_benefits_access')
            <li class="menu-item">
                <a href="{{ route('employeeBenefits.index') }}" class="menu-link">
                    <span class="menu-text">Employee Benefit</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan

        @can('departments_access')
            <li class="menu-item">
                <a href="{{ route('departments.index') }}" class="menu-link">
                    <span class="menu-text">Department</span>
                    <i class="menu-arrow"></i>
                </a>
            </li>
        @endcan

        @if(env("PAYROLL"))
            @can('payrolls_access')
                <li class="menu-item">
                    <a href="{{ route('payrolls.index') }}" class="menu-link">
                        <span class="menu-text">Payroll</span>
                        <i class="menu-arrow"></i>
                    </a>
                </li>
            @endcan
        @endif

        <li class="menu-item">
            <a href="{{ route('teams.index') }}" class="menu-link">
                <span class="menu-text">Team</span>
                <i class="menu-arrow"></i>
            </a>
        </li>

        <li class="menu-item">
            <a href="{{ route('employeeShifts.index') }}" class="menu-link">
                <span class="menu-text">Employee Shifts</span>
                <i class="menu-arrow"></i>
            </a>
        </li>

        <li class="menu-item menu-item-active">
            <a href="{{ route('employeeShiftHolidays.index') }}" class="menu-link">
                <span class="menu-text">Holidays</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
    </ul>
</div>
<!--end::Header Menu-->