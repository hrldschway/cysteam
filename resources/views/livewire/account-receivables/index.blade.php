<div>
    <div class="row">
        <div class="col-xl-4">
            <div class="card card-custom gutter-b mb-5">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3">
								<span class="font-weight-bolder"> @money($overallAccountReceivables->sum('balance') ?? 0, 'PHP')</span>
								<span class="text-muted text-sm">from @money($overallAccountReceivables->sum('total') ?? 0, 'PHP')</span>
							</div>
                            <div class="text-black-50 font-size-lg font-weight-bold">
                                Total Receivables
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="flaticon-coins text-success icon-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
			<div class="card card-custom  gutter-b">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">{{ count($overallAccountReceivables) }}</div>
                            <div class="text-black-50 font-size-lg font-weight-bold">
                                Total Indebted Customer
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="flaticon-users-1 text-primary icon-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
		<div class="col-xl-8">
			<div class="card card-custom">
				<div class="card-header flex-wrap">
					<div class="card-title">
						<h3 class="card-label">
							Account Receivables Aging Summary
						</h3>
					</div>
				</div>
		
				<div class="card-body">
					<table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
						<thead>
							<tr>
								<th>Current</th>
								<th>1-15 Days</th>
								<th>16-30 Days</th>
								<th>31-45 Days</th>
								<th>46-60 Days</th>
								<th>61-90 Days</th>
								<th>90+ Days</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td>@money($getAgingAccountReceivablesSummary->current ?? 0, 'PHP')</td>
								<td>@money($getAgingAccountReceivablesSummary->ar_1_15_days ?? 0, 'PHP')</td>
								<td>@money($getAgingAccountReceivablesSummary->ar_16_30_days ?? 0, 'PHP')</td>
								<td>@money($getAgingAccountReceivablesSummary->ar_31_45_days ?? 0, 'PHP')</td>
								<td>@money($getAgingAccountReceivablesSummary->ar_46_60_days ?? 0, 'PHP')</td>
								<td>@money($getAgingAccountReceivablesSummary->ar_61_90_days ?? 0, 'PHP')</td>
								<td>@money($getAgingAccountReceivablesSummary->ar_90_days_up ?? 0, 'PHP')</td>
							</tr>
						</tbody>
					</table>
					<br>
				</div>
			</div>
		</div>
        {{-- Total Outstanding Balance --}}
    </div>

	<div class="row">
		<div class="col-xl-12">
			<div class="card card-custom  gutter-b">
				<div class="card-header border-0 pt-5 d-flex align-items-center justify-content-between">
					<h3 class="card-title align-items-start flex-column"> <span class="card-label font-weight-bolder text-dark"> Receivables vs Collections 2023 </span> </h3>
				</div>
				<div class="card-body">
					<div id="chart"></div>
				</div>
			</div>
		</div>
	</div>

	<div class="row">
        <div class="col-xl-12">
			<div class="card card-custom  gutter-b">
				<div class="card-header border-0 pt-5 d-flex align-items-center justify-content-between">
					<h3 class="card-title align-items-start flex-column">
						<span class="card-label font-weight-bolder text-dark">
							Account Receivables Aging Schedule
						</span>
					</h3>
				</div>
				<div class="card-body pt-0">
                    <div class="w-100">
                        <div class="form-group mb-5">
                            <div class="input-group">
                                <input wire:model="search" type="search" class="form-control" name="search" placeholder="Search for..."/>
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div wire:loading class="col-md-12">
                        <div class="w-100 d-flex justify-content-center align-items-center mb-5">
                            <span class="spinner spinner-track spinner-md mr-8" role="status" aria-hidden="true"></span>
                            <span class="text-dark-75 text-xl">Loading...</span>
                        </div>
                    </div>
					<div class="table-responsive">
                        @if ($accountReceivables->isNotEmpty())
                            <table wire:loading.remove class="table table-borderless table-vertical-center table-head-custom table-head-bg">
                                <thead>
                                    <th class="whitespace-no-wrap">Customer</th>
                                    <th class="whitespace-no-wrap">Total</th>
                                    <th class="whitespace-no-wrap">Balance</th>
                                    <th class="whitespace-no-wrap">Last Payment</th>
                                    <th class="whitespace-no-wrap">Last Payment At</th>
                                    <th class="whitespace-no-wrap">Future</th>
                                    <th class="whitespace-no-wrap">Current</th>
                                    <th class="whitespace-no-wrap">1-15 Days</th>
                                    <th class="whitespace-no-wrap">16-30 Days</th>
                                    <th class="whitespace-no-wrap">31-45 Days</th>
                                    <th class="whitespace-no-wrap">46-60 Days</th>
                                    <th class="whitespace-no-wrap">61-90 Days</th>
                                    <th class="whitespace-no-wrap">90+ Days</th>
                                    <th></th>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <span class="d-block font-weight-bold whitespace-no-wrap text-muted"> Total </span>
                                        </td>
                                        <td>
                                            <span class="text-muted text-sm">@money($accountReceivables->sum('total') ?? 0, 'PHP')</span>
                                        </td>
                                        <td>
                                            <span class="text-muted text-sm">@money($accountReceivables->sum('balance') ?? 0, 'PHP')</span>
                                        </td>
                                        <td>
                                            <span class="text-muted text-sm">@money($accountReceivables->sum('last_payment') ?? 0, 'PHP')</span>
                                        </td>
                                        <td>
                                            
                                        </td>
                                        <td>
                                            <span class="text-muted text-sm">@money($accountReceivables->sum('ar_future') ?? 0, 'PHP')</span>
                                        </td>
                                        <td>
                                            <span class="text-muted text-sm">@money($accountReceivables->sum('ar_current') ?? 0, 'PHP')</span>
                                        </td>
                                        <td>
                                            <span class="text-muted text-sm">@money($accountReceivables->sum('ar_1_15_days') ?? 0, 'PHP')</span>
                                        </td>
                                        <td>
                                            <span class="text-muted text-sm">@money($accountReceivables->sum('ar_16_30_days') ?? 0, 'PHP')</span>
                                        </td>
                                        <td>
                                            <span class="text-muted text-sm">@money($accountReceivables->sum('ar_31_45_days') ?? 0, 'PHP')</span>
                                        </td>
                                        <td>
                                            <span class="text-muted text-sm">@money($accountReceivables->sum('ar_46_60_days') ?? 0, 'PHP')</span>
                                        </td>
                                        <td>
                                            <span class="text-muted text-sm">@money($accountReceivables->sum('ar_61_90_days') ?? 0, 'PHP')</span>
                                        </td>
                                        <td>
                                            <span class="text-muted text-sm">@money($accountReceivables->sum('ar_91_plus_days') ?? 0, 'PHP')</span>
                                        </td>
                                        <td class="text-right">
                                        </td>
                                    </tr>
                                    @foreach ($accountReceivables as $accountReceivable)
                                        <tr>
                                            <td>
                                                <span class="d-block font-weight-bold whitespace-no-wrap">
                                                {{ $accountReceivable->name }}
                                                </span>
                                                <div class="line-height-sm">
                                                    <span class="text-muted text-xs">
                                                        {{ $accountReceivable->municipality }} {{ $accountReceivable->barangay ? '(' .$accountReceivable->barangay .')' : '' }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                @money($accountReceivable->total ?? 0, 'PHP')
                                            </td>
                                            <td>
                                                @money($accountReceivable->balance ?? 0, 'PHP')
                                            </td>
                                            <td>
                                                @money($accountReceivable->last_payment ?? 0, 'PHP')
                                            </td>
                                            <td>
                                                {{ isset($accountReceivable->last_payment_at) ? Carbon\Carbon::parse($accountReceivable->last_payment_at)->diffForHumans() : '' }}
                                            </td>
                                            <td>
                                                @money($accountReceivable->ar_future ?? 0, 'PHP')
                                            </td>
                                            <td>
                                                @money($accountReceivable->ar_current ?? 0, 'PHP')
                                            </td>
                                            <td>
                                                @money($accountReceivable->ar_1_15_days ?? 0, 'PHP')
                                            </td>
                                            <td>
                                                @money($accountReceivable->ar_16_30_days ?? 0, 'PHP')
                                            </td>
                                            <td>
                                                @money($accountReceivable->ar_31_45_days ?? 0, 'PHP')
                                            </td>
                                            <td>
                                                @money($accountReceivable->ar_46_60_days ?? 0, 'PHP')
                                            </td>
                                            <td>
                                                @money($accountReceivable->ar_61_90_days ?? 0, 'PHP')
                                            </td>
                                            <td>
                                                @money($accountReceivable->ar_91_plus_days ?? 0, 'PHP')
                                            </td>
                                            <td class="text-right">
                                                <a href="{{ route('collections.transactions', $accountReceivable->id) }}"
                                                    class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1">
                                                    <span class="svg-icon svg-icon-primary svg-icon-lg"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Visible.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24" height="24"/>
                                                            <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                            <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                                                        </g>
                                                    </svg><!--end::Svg Icon--></span>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="w-100 d-flex justify-content-center">
                                <div class="d-flex flex-col align-items-center">
                                    <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                            <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                                        </g>
                                    </svg><!--end::Svg Icon--></span>
                                    @if ($search)
                                        <span class="text-lg text-dark mt-5">There are no results for "{{ $search }}".</span>
                                    @else
                                        <span class="text-lg text-dark mt-5">No results found.</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                        @if (method_exists($accountReceivables, 'links'))
                            <div class="w-100 d-flex justify-content-center">
                                {{ $accountReceivables->links() }}
                            </div>
                        @endif
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $.ajax({
                type: "GET",
                url: "/collections/receivables-vs-collections-chart/2023",
                data: { 
                        _token: $('input[name="_token"]').val()
                    }
                }).done(function( data ) {
                    receivablesVsCollections(data);
            });
        });
        
        function receivablesVsCollections(data){
                var options = {
                    series: [{
                        name: 'Receivables',
                        type: 'column',
                        data: data.receivables.map(parseFloat)
                    }, {
                        name: 'Collections',
                        type: 'column',
                        data: data.collections.map(parseFloat)
                    }, {
                        name: 'Invoice Transactions',
                        type: 'line',
                        data: data.invoiceTransactions.map(parseFloat)
                    }, {
                        name: 'Payment Transactions',
                        type: 'line',
                        data: data.paymentTransactions.map(parseFloat)
                    }],
                    chart: {
                        height: 350,
                        type: 'line',
                        stacked: false
                    },
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        width: [1, 1, 4]
                    },
                    xaxis: {
                        categories: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                    },
                    yaxis: [
                    {
                        axisTicks: {
                            show: true,
                        },
                        axisBorder: {
                            show: true,
                            color: '#008FFB'
                        },
                        labels: {
                            style: {
                                colors: '#008FFB',
                            },
                            formatter: function (value) {
                                return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                            }
                        },
                        title: {
                        text: "Receivables",
                            style: {
                                color: '#008FFB',
                            }
                        },
                        tooltip: {
                            enabled: true
                        }
                    },
                    {
                        seriesName: 'Collections',
                        opposite: true,
                        axisTicks: {
                            show: true,
                        },
                        axisBorder: {
                            show: true,
                            color: '#00E396'
                        },
                        labels: {
                            style: {
                                colors: '#00E396',
                            },
                            formatter: function (value) {
                                return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                            }
                        },
                        title: {
                        text: "Collections",
                            style: {
                                color: '#00E396',
                            }
                        },
                    },
                    {
                        seriesName: 'Invoice Transactions',
                        opposite: false,
                        axisTicks: {
                            show: true,
                        },
                        axisBorder: {
                            show: true,
                            color: '#FEB019'
                            },
                            labels: {
                            style: {
                                colors: '#FEB019',
                            },
                            formatter: function (value) {
                                return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                            }
                        },
                        title: {
                            text: "Invoice Transactions",
                            style: {
                                color: '#FEB019',
                            }
                        }
                    },
                    {
                        seriesName: 'Payment Transactions',
                        opposite: true,
                        axisTicks: {
                            show: true,
                        },
                        axisBorder: {
                            show: true,
                            color: '#ff4560'
                            },
                            labels: {
                            style: {
                                colors: '#ff4560',
                            },
                            formatter: function (value) {
                                return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                            }
                        },
                        title: {
                            text: "Payment Transactions",
                            style: {
                                color: '#ff4560',
                            }
                        }
                    },
                    ],
                    tooltip: {
                        fixed: {
                            enabled: true,
                            position: 'topLeft', // topRight, topLeft, bottomRight, bottomLeft
                            offsetY: 30,
                            offsetX: 60
                        },
                    },
                    legend: {
                        horizontalAlign: 'left',
                        offsetX: 40
                    }
                };

                var chart = new ApexCharts(document.querySelector("#chart"), options);
                chart.render();
            }

    </script>
@endpush
