@extends('layouts.admin')

@section('title', 'Collection')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    <div class="row">
        {{-- Total Outstanding Balance --}}
        <div class="col-xl-4">
            <div class="card card-custom gutter-b mb-5">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3">
								<span class="font-weight-bolder"> @money(collect($accountReceivablesOverview)->sum('balance') ?? 0, 'PHP')</span>
								<span class="text-muted text-sm">from @money(collect($accountReceivablesOverview)->sum('total') ?? 0, 'PHP')</span>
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
                            <div class="font-size-h3 font-weight-bolder">{{ count($accountReceivablesOverview) }}</div>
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
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-borderless table-vertical-center table-head-custom table-head-bg">
						<thead>
							<tr>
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
							</tr>
						</thead>
						<tbody>
							<tr>
								<td>
									<span class="d-block font-weight-bold whitespace-no-wrap text-muted"> Total </span>
								</td>
								<td>
									<span class="text-muted text-sm">@money(collect($accountReceivablesOverview)->sum('total') ?? 0, 'PHP')</span>
								</td>
								<td>
									<span class="text-muted text-sm">@money(collect($accountReceivablesOverview)->sum('balance') ?? 0, 'PHP')</span>
								</td>
								<td>
									<span class="text-muted text-sm">@money(collect($accountReceivablesOverview)->sum('last_payment') ?? 0, 'PHP')</span>
								</td>
								<td>
									
								</td>
								<td>
									<span class="text-muted text-sm">@money(collect($accountReceivablesOverview)->sum('ar_future') ?? 0, 'PHP')</span>
								</td>
								<td>
									<span class="text-muted text-sm">@money(collect($accountReceivablesOverview)->sum('ar_current') ?? 0, 'PHP')</span>
								</td>
								<td>
									<span class="text-muted text-sm">@money(collect($accountReceivablesOverview)->sum('ar_1_15_days') ?? 0, 'PHP')</span>
								</td>
								<td>
									<span class="text-muted text-sm">@money(collect($accountReceivablesOverview)->sum('ar_16_30_days') ?? 0, 'PHP')</span>
								</td>
								<td>
									<span class="text-muted text-sm">@money(collect($accountReceivablesOverview)->sum('ar_31_45_days') ?? 0, 'PHP')</span>
								</td>
								<td>
									<span class="text-muted text-sm">@money(collect($accountReceivablesOverview)->sum('ar_46_60_days') ?? 0, 'PHP')</span>
								</td>
								<td>
									<span class="text-muted text-sm">@money(collect($accountReceivablesOverview)->sum('ar_61_90_days') ?? 0, 'PHP')</span>
								</td>
								<td>
									<span class="text-muted text-sm">@money(collect($accountReceivablesOverview)->sum('ar_91_plus_days') ?? 0, 'PHP')</span>
								</td>
								<td class="text-right">
								</td>
							</tr>
							@foreach ($accountReceivablesOverview as $accountReceivable)
							<tr>
								<td>
									<span class="d-block font-weight-bold whitespace-no-wrap">
									{{ $accountReceivable->name }}
									</span>
									<span class="text-muted text-xs">
										{{ $accountReceivable->municipality }} {{ $accountReceivable->barangay ? '(' .$accountReceivable->barangay .')' : '' }}
									</span>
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
											<i class="la la-eye"></i>
										</a>
								</td>
							</tr>
							@endforeach
						</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
    {{-- @livewire('collection.index') --}}
@endsection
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
				console.log(data, data.receivables.map(parseFloat));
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