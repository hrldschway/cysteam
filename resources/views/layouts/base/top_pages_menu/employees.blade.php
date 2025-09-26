<div id="kt_header_menu" class="header-menu header-menu-mobile header-menu-layout-default">
    <ul class="menu-nav">
        <li class="menu-item menu-item-submenu menu-item-open-dropdown" data-menu-toggle="click" aria-haspopup="true">
            <a href="javascript:;" class="menu-link menu-toggle bg-success"><span class="menu-text text-white">Employee Menu</span><i
                    class="menu-arrow"></i>
            </a>
            <div class="menu-submenu  menu-submenu-fixed menu-submenu-left" style="width:450px"
                data-hor-direction="menu-submenu-left">
                <div class="menu-subnav">
                    <ul class="menu-content">
                        <li class="menu-item ">
                            <ul class="menu-inner">
                                @can('employees_access')
                                <li class="menu-item menu-item-active" aria-haspopup="true">
                                    <a href="{{ route('employees.index') }}" class="menu-link">
                                        <i class="menu-bullet menu-bullet-line"></i>
                                        <span class="menu-text">Employee</span>
                                    </a>
                                </li>
                                @endcan
        
                                @can('employee_rates_access')
                                    <li class="menu-item" aria-haspopup="true">
                                        <a href="{{ route('employeeRates.index') }}" class="menu-link">
                                            <i class="menu-bullet menu-bullet-line"></i>
                                            <span class="menu-text">Employee Rate</span>
                                        </a>
                                    </li>
                                @endcan

                                @can('employee_benefit_types_access')
                                    <li class="menu-item" aria-haspopup="true">
                                        <a href="{{ route('employeeBenefitTypes.index') }}" class="menu-link">
                                            <i class="menu-bullet menu-bullet-line"></i>
                                            <span class="menu-text">Employee Benefit Type</span>
                                        </a>
                                    </li>
                                @endcan

                                @can('employee_benefits_access')
                                    <li class="menu-item" aria-haspopup="true">
                                        <a href="{{ route('employeeBenefits.index') }}" class="menu-link">
                                            <i class="menu-bullet menu-bullet-line"></i>
                                            <span class="menu-text">Employee Benefit</span>
                                        </a>
                                    </li>
                                @endcan

                                @can('departments_access')
                                    <li class="menu-item" aria-haspopup="true">
                                        <a href="{{ route('departments.index') }}" class="menu-link">
                                            <i class="menu-bullet menu-bullet-line"></i>
                                            <span class="menu-text">Department</span>
                                        </a>
                                    </li>
                                @endcan

                                @if(config('modules.payroll'))
                                    @can('payrolls_access')
                                        <li class="menu-item" aria-haspopup="true">
                                            <a href="{{ route('payrolls.index') }}" class="menu-link">
                                                <i class="menu-bullet menu-bullet-line"></i>
                                                <span class="menu-text">Payroll</span>
                                            </a>
                                        </li>
                                    @endcan
                                @endif

                                <li class="menu-item" aria-haspopup="true">
                                    <a href="{{ route('teams.index') }}" class="menu-link">
                                        <i class="menu-bullet menu-bullet-line"></i>
                                        <span class="menu-text">Team</span>
                                    </a>
                                </li>

                                <li class="menu-item" aria-haspopup="true">
                                    <a href="{{ route('employeeShifts.index') }}" class="menu-link">
                                        <i class="menu-bullet menu-bullet-line"></i>
                                        <span class="menu-text">Employee Shifts</span>
                                    </a>
                                </li>

                                <li class="menu-item" aria-haspopup="true">
                                    <a href="{{ route('employeeShiftHolidays.index') }}" class="menu-link">
                                        <i class="menu-bullet menu-bullet-line"></i>
                                        <span class="menu-text">Holidays</span>
                                    </a>
                                </li>

                                <li class="menu-item" aria-haspopup="true">
                                    <a href="{{ route('overtimes.index') }}" class="menu-link">
                                        <i class="menu-bullet menu-bullet-line"></i>
                                        <span class="menu-text">Overtime</span>
                                    </a>
                                </li>

                                <li class="menu-item" aria-haspopup="true">
                                    <a href="{{ route('payslipDeductionTypes.index') }}" class="menu-link">
                                        <i class="menu-bullet menu-bullet-line"></i>
                                        <span class="menu-text">Deduction Types</span>
                                    </a>
                                </li>

                                <li class="menu-item" aria-haspopup="true">
                                    <a href="{{ route('cashAdvances.index') }}" class="menu-link">
                                        <i class="menu-bullet menu-bullet-line"></i>
                                        <span class="menu-text">Cash Advance</span>
                                    </a>
                                </li>

                                <li class="menu-item" aria-haspopup="true">
                                    <a href="{{ route('employeeLoans.index') }}" class="menu-link">
                                        <i class="menu-bullet menu-bullet-line"></i>
                                        <span class="menu-text">Employee Loan</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </li>
        <li class="menu-item">
            <a href="{{ route('employeeCommissions.index') }}" class="menu-link">
                <span class="menu-text">Employee Commissions</span>
                <i class="menu-arrow"></i>
            </a>
        </li>
    </ul>
</div>