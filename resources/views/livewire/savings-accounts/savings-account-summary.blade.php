<div class="savings-account-summary">
    <div class="card card-custom gutter-b">
        <div class="card-header border-0 pt-5">
            <h3 class="card-title align-items-start flex-column">
                <span class="card-label font-weight-bolder text-dark">Savings Account Summary</span>
                <span class="text-muted mt-3 font-weight-bold font-size-sm">Financial health overview and savings statistics</span>
            </h3>
            <div class="card-toolbar">
                @if($hasSavingsAccount)
                    {{-- @if($customerId)
                        <a href="{{ route('savings-accounts.customer', $customerId) }}" class="btn btn-sm btn-light-primary font-weight-bolder">
                            <i class="la la-eye"></i> View All Accounts
                        </a>
                    @elseif($borrowerId)
                        <a href="{{ route('savings-accounts.borrower', $borrowerId) }}" class="btn btn-sm btn-light-primary font-weight-bolder">
                            <i class="la la-eye"></i> View Accounts
                        </a>
                    @endif --}}
                @endif
            </div>
        </div>
        <div class="card-body">
            @if($hasSavingsAccount)
                <!-- Account Stats for users with savings accounts -->
                <div class="row mb-7">
                    <div class="col-lg-6 col-xl-3">
                        <div class="card card-custom bg-light-success card-stretch gutter-b">
                            <div class="card-body">
                                <span class="svg-icon svg-icon-2x svg-icon-success">
                                    <i class="flaticon2-box-1 icon-2x text-success"></i>
                                </span>
                                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">@money($totalSavings, 'PHP')</span>
                                <span class="font-weight-bold text-muted font-size-sm">Total Savings Balance</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-xl-3">
                        <div class="card card-custom bg-light-info card-stretch gutter-b">
                            <div class="card-body">
                                <span class="svg-icon svg-icon-2x svg-icon-info">
                                    <i class="flaticon2-chart icon-2x text-info"></i>
                                </span>
                                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">@money($totalInterestEarned, 'PHP')</span>
                                <span class="font-weight-bold text-muted font-size-sm">Total Interest Earned</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-xl-3">
                        <div class="card card-custom bg-light-danger card-stretch gutter-b">
                            <div class="card-body">
                                <span class="svg-icon svg-icon-2x svg-icon-danger">
                                    <i class="flaticon2-layers-1 icon-2x text-danger"></i>
                                </span>
                                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">{{ $accountCount }}</span>
                                <span class="font-weight-bold text-muted font-size-sm">Active Accounts</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-xl-3">
                        <div class="card card-custom bg-light-warning card-stretch gutter-b">
                            <div class="card-body">
                                <span class="svg-icon svg-icon-2x svg-icon-warning">
                                    <i class="flaticon-coins icon-2x text-warning"></i>
                                </span>
                                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">{{ $depositCount }}</span>
                                <span class="font-weight-bold text-muted font-size-sm">Total Deposits Made</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Section -->
                <div class="row">
                    <div class="col-xl-12 mb-5">
                        <div class="d-flex justify-content-end">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm @if($chartPeriod == '3months') btn-primary @else btn-light-primary @endif" 
                                    wire:click="setChartPeriod('3months')">3 Months</button>
                                <button type="button" class="btn btn-sm @if($chartPeriod == '6months') btn-primary @else btn-light-primary @endif" 
                                    wire:click="setChartPeriod('6months')">6 Months</button>
                                <button type="button" class="btn btn-sm @if($chartPeriod == '12months') btn-primary @else btn-light-primary @endif" 
                                    wire:click="setChartPeriod('12months')">1 Year</button>
                                <button type="button" class="btn btn-sm @if($chartPeriod == 'ytd') btn-primary @else btn-light-primary @endif" 
                                    wire:click="setChartPeriod('ytd')">YTD</button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Savings Growth Chart -->
                    <div class="col-xl-6">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header h-auto border-0">
                                <div class="card-title py-5">
                                    <h3 class="card-label">
                                        <span class="d-block text-dark font-weight-bolder">Savings Growth</span>
                                        <span class="d-block text-muted mt-2 font-size-sm">Balance trend over time</span>
                                    </h3>
                                </div>
                            </div>
                            <div class="card-body position-relative">
                                <div wire:loading wire:target="setChartPeriod" class="position-absolute d-flex align-items-center justify-content-center" 
                                    style="top:0; left:0; right:0; bottom:0; background-color:rgba(255,255,255,0.7); z-index:10;">
                                    <div class="spinner spinner-primary spinner-lg"></div>
                                </div>
                                <div id="savings_growth_chart" style="height: 250px;" wire:ignore></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Monthly Deposits Chart -->
                    <div class="col-xl-6">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header h-auto border-0">
                                <div class="card-title py-5">
                                    <h3 class="card-label">
                                        <span class="d-block text-dark font-weight-bolder">Monthly Deposits</span>
                                        <span class="d-block text-muted mt-2 font-size-sm">Deposit activity by month</span>
                                    </h3>
                                </div>
                            </div>
                            <div class="card-body position-relative">
                                <div wire:loading wire:target="setChartPeriod" class="position-absolute d-flex align-items-center justify-content-center" 
                                    style="top:0; left:0; right:0; bottom:0; background-color:rgba(255,255,255,0.7); z-index:10;">
                                    <div class="spinner spinner-primary spinner-lg"></div>
                                </div>
                                <div id="monthly_deposits_chart" style="height: 250px;" wire:ignore></div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Information for users without savings accounts -->
                <div class="alert alert-custom alert-notice alert-light-info fade show mb-5" role="alert">
                    <div class="alert-icon">
                        <i class="flaticon-info text-info"></i>
                    </div>
                    <div class="alert-text">
                        <strong>No savings accounts found.</strong> Start saving today to build financial security and earn interest on your deposits!
                    </div>
                </div>
                
                <div class="card card-custom bg-light-warning mb-8">
                    <div class="card-body p-5">
                        <h3 class="font-weight-bolder text-dark mb-5">Why Open a Savings Account?</h3>
                        <div class="d-flex align-items-center mb-5">
                            <div class="symbol symbol-40 symbol-light-success mr-5">
                                <span class="symbol-label">
                                    <i class="flaticon2-protection text-success"></i>
                                </span>
                            </div>
                            <div class="d-flex flex-column flex-grow-1">
                                <span class="text-dark-75 font-weight-bold">Financial Security</span>
                                <span class="text-muted">Build an emergency fund for unexpected expenses</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-5">
                            <div class="symbol symbol-40 symbol-light-info mr-5">
                                <span class="symbol-label">
                                    <i class="flaticon-coins text-info"></i>
                                </span>
                            </div>
                            <div class="d-flex flex-column flex-grow-1">
                                <span class="text-dark-75 font-weight-bold">Earn Interest</span>
                                <span class="text-muted">Let your money work for you with competitive interest rates</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="symbol symbol-40 symbol-light-primary mr-5">
                                <span class="symbol-label">
                                    <i class="flaticon2-analytics-2 text-primary"></i>
                                </span>
                            </div>
                            <div class="d-flex flex-column flex-grow-1">
                                <span class="text-dark-75 font-weight-bold">Loan Benefits</span>
                                <span class="text-muted">Savings account holders may qualify for better loan terms</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Available Account Types Section -->
            <div class="separator separator-dashed my-8"></div>
            
            <h3 class="font-weight-bolder text-dark mb-7">Available Account Types</h3>
            <div class="row mb-5">
                @foreach($accountTypes as $accountType)
                <div class="col-lg-4">
                    <div class="card card-custom card-stretch bg-light-primary gutter-b">
                        <div class="card-header border-0">
                            <h3 class="card-title font-weight-bolder text-primary">{{ $accountType->type_name }}</h3>
                        </div>
                        <div class="card-body pt-2">
                            <div class="text-center mb-10">
                                <div class="font-size-h1 font-weight-bolder text-primary mb-3">{{ $accountType->interest_rate }}%</div>
                                <div class="font-size-sm text-muted">Annual Interest Rate</div>
                            </div>
                            <div class="d-flex align-items-center mb-5">
                                <div class="bullet bullet-dot bg-success mr-3"></div>
                                <div class="text-dark-75">Minimum Balance: <strong>@money($accountType->minimum_balance, 'PHP')</strong></div>
                            </div>
                            <div class="d-flex align-items-center mb-5">
                                <div class="bullet bullet-dot bg-success mr-3"></div>
                                <div class="text-dark-75">Interest compounded {{ ucfirst($accountType->interest_frequency ?? 'monthly') }}</div>
                            </div>
                            <button class="btn btn-primary btn-block mt-5" onclick="openNewAccountModal('{{ $accountType->id }}')">Open This Account</button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Check if ECharts is available
            if (typeof echarts === 'undefined') {
                console.error('ECharts library not found');
                return;
            }
            
            // Initialize growth chart with data
            let growthChart = null;
            let depositsChart = null;
            
            function initializeCharts() {
                if (document.getElementById('savings_growth_chart')) {
                    if (growthChart === null) {
                        growthChart = echarts.init(document.getElementById('savings_growth_chart'));
                    }
                    renderGrowthChart();
                }
                
                if (document.getElementById('monthly_deposits_chart')) {
                    if (depositsChart === null) {
                        depositsChart = echarts.init(document.getElementById('monthly_deposits_chart'));
                    }
                    renderDepositsChart();
                }
            }
            
            function renderGrowthChart() {
                if (!growthChart) return;
                
                const months = @json($savingsGrowth['months'] ?? []);
                const balances = @json($savingsGrowth['balances'] ?? []);
                
                console.log('Growth Chart Data:', { months, balances });
                
                const option = {
                    tooltip: {
                        trigger: 'axis',
                        formatter: function(params) {
                            return params[0].name + '<br/>' +
                                params[0].seriesName + ': ₱' + params[0].value.toLocaleString('en-US', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                });
                        }
                    },
                    grid: {
                        left: '3%',
                        right: '4%',
                        bottom: '3%',
                        containLabel: true
                    },
                    xAxis: {
                        type: 'category',
                        data: months,
                        axisLabel: {
                            rotate: 45,
                            interval: 0
                        }
                    },
                    yAxis: {
                        type: 'value',
                        axisLabel: {
                            formatter: function(value) {
                                return '₱' + value.toLocaleString('en-US', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                });
                            }
                        }
                    },
                    series: [{
                        name: 'Balance',
                        data: balances,
                        type: 'line',
                        smooth: true,
                        symbol: 'circle',
                        symbolSize: 8,
                        itemStyle: {
                            color: '#1BC5BD'
                        },
                        emphasis: {
                            itemStyle: {
                                borderWidth: 3,
                                shadowBlur: 10,
                                shadowOffsetX: 0,
                                shadowColor: 'rgba(0, 0, 0, 0.5)'
                            }
                        },
                        areaStyle: {
                            color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [
                                { offset: 0, color: 'rgba(27, 197, 189, 0.7)' },
                                { offset: 1, color: 'rgba(27, 197, 189, 0.1)' }
                            ])
                        },
                    }]
                };
                
                growthChart.setOption(option);
            }
            
            function renderDepositsChart() {
                if (!depositsChart) return;
                
                const months = @json($monthlyDeposits['months'] ?? []);
                const deposits = @json($monthlyDeposits['deposits'] ?? []);
                
                console.log('Deposit Chart Data:', { months, deposits });
                
                // ...existing code for deposits chart options...
                const option = {
                    // ...existing chart options...
                    tooltip: {
                        trigger: 'axis',
                        formatter: function(params) {
                            return params[0].name + '<br/>' +
                                params[0].seriesName + ': ₱' + params[0].value.toLocaleString('en-US', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                });
                        }
                    },
                    grid: {
                        left: '3%',
                        right: '4%',
                        bottom: '3%',
                        containLabel: true
                    },
                    xAxis: {
                        type: 'category',
                        data: months,
                        axisLabel: {
                            rotate: 45,
                            interval: 0
                        }
                    },
                    yAxis: {
                        type: 'value',
                        axisLabel: {
                            formatter: function(value) {
                                return '₱' + value.toLocaleString('en-US', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                });
                            }
                        }
                    },
                    series: [{
                        name: 'Deposits',
                        data: deposits,
                        type: 'bar',
                        itemStyle: {
                            color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [
                                { offset: 0, color: '#3699FF' },
                                { offset: 1, color: '#2780E3' }
                            ])
                        },
                    }]
                };
                
                depositsChart.setOption(option);
            }
            
            // Initialize charts on page load with delay to ensure DOM is ready
            setTimeout(initializeCharts, 300);
            
            // Handle window resize
            window.addEventListener('resize', function() {
                if (growthChart) growthChart.resize();
                if (depositsChart) depositsChart.resize();
            });
            
            // Listen for Livewire updates
            window.addEventListener('livewire:load', function() {
                setTimeout(initializeCharts, 300);
            });
            
            // Special direct listener for chart updates
            Livewire.hook('message.processed', (message, component) => {
                if (component.fingerprint.name === 'savings-accounts.savings-account-summary') {
                    console.log('Livewire message processed, updating charts');
                    setTimeout(initializeCharts, 300);
                }
            });
        });
        
        // Function to open new account modal
        function openNewAccountModal(accountTypeId) {
            // ...existing code...
        }
    </script>
    @endpush
</div>