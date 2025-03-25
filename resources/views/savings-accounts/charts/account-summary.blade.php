<div class="col-xl-6">
    <div class="card card-custom card-stretch gutter-b">
        <div class="card-header h-auto border-0">
            <div class="card-title py-5">
                <h3 class="card-label">
                    <span class="d-block text-dark font-weight-bolder">
                        Savings Growth
                    </span>
                    <span class="d-block text-muted mt-2 font-size-sm">
                        Balance trend over time
                    </span>
                </h3>
            </div>
        </div>
        <div class="card-body position-relative">
            <div wire:loading.remove wire:target="setChartPeriod" id="savings_growth_chart"
                style="height: 300px; width: 500px;" wire:ignore>
            </div>

            <div wire:loading wire:target="setChartPeriod">
                <div class="position-absolute d-flex align-items-center justify-content-center"
                    style="top:0; left:0; right:0; bottom:0; background-color:rgba(255,255,255,0.7); z-index:10;">
                    <div class="spinner spinner-primary spinner-lg"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-xl-6">
    <div class="card card-custom card-stretch gutter-b">
        <div class="card-header h-auto border-0">
            <div class="card-title py-5">
                <h3 class="card-label">
                    <span class="d-block text-dark font-weight-bolder">
                        Monthly Deposits
                    </span>
                    <span class="d-block text-muted mt-2 font-size-sm">
                        Deposit activity by month
                    </span>
                </h3>
            </div>
        </div>
        <div class="card-body position-relative">
            <div wire:loading.remove wire:target="setChartPeriod" id="monthly_deposits_chart"
                style="height: 300px; width: 500px;" wire:ignore>
            </div>

            <div wire:loading wire:target="setChartPeriod">
                <div class="position-absolute d-flex align-items-center justify-content-center"
                    style="top:0; left:0; right:0; bottom:0; background-color:rgba(255,255,255,0.7); z-index:10;">
                    <div class="spinner spinner-primary spinner-lg"></div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            if (typeof echarts === 'undefined') {
                console.error('ECharts library not found');
                return;
            }

            @this.setChartPeriod(@this.get('chartPeriod'));
            renderGrowthChart();
            renderMonthlyDeposits();

            window.addEventListener('refreshCharts', event => {
                renderGrowthChart(
                    event.detail.savingsGrowth.months,
                    event.detail.savingsGrowth.balances
                );
                renderMonthlyDeposits(
                    event.detail.monthlyDeposits.months,
                    event.detail.monthlyDeposits.deposits
                );
            });

            function renderGrowthChart(months = [], balances = []) {
                if (document.getElementById('savings_growth_chart')) {
                    const growthChart = echarts.init(document.getElementById('savings_growth_chart'));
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
                                color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                                        offset: 0,
                                        color: 'rgba(27, 197, 189, 0.7)'
                                    },
                                    {
                                        offset: 1,
                                        color: 'rgba(27, 197, 189, 0.1)'
                                    }
                                ])
                            },
                        }]
                    };

                    growthChart.setOption(option);
                }
            }

            function renderMonthlyDeposits($months = [], $deposits = []) {
                const chartElement = document.getElementById('monthly_deposits_chart');

                if (chartElement) {
                    const depositsChart = echarts.init(chartElement);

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
                            data: $months,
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
                            data: $deposits,
                            type: 'bar',
                            itemStyle: {
                                color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                                        offset: 0,
                                        color: '#3699FF'
                                    },
                                    {
                                        offset: 1,
                                        color: '#2780E3'
                                    }
                                ])
                            },
                        }]
                    };

                    depositsChart.setOption(option);

                    // Ensure the chart resizes with the window
                    window.addEventListener('resize', function() {
                        depositsChart.resize();
                    });

                    // Resize on Livewire updates
                    document.addEventListener("livewire:load", function() {
                        depositsChart.resize();
                    });
                }
            }
        });
    </script>
@endpush
