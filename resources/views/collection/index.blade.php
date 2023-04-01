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
                            <div class="font-size-h3 font-weight-bolder">@money($totalReceivables ?? 0, 'PHP')</div>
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
                            <div class="font-size-h3 font-weight-bolder">{{ $totalCustomers }}</div>
                            <div class="text-black-50 font-size-lg font-weight-bold">
                                Total Customers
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
							Aging Account Receivables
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
								<td>{{ $getAgingAccountReceivablesSummary->current}}</td>
								<td>{{ $getAgingAccountReceivablesSummary->ar_1_15_days }}</td>
								<td>{{ $getAgingAccountReceivablesSummary->ar_16_30_days }}</td>
								<td>{{ $getAgingAccountReceivablesSummary->ar_31_45_days }}</td>
								<td>{{ $getAgingAccountReceivablesSummary->ar_46_60_days }}</td>
								<td>{{ $getAgingAccountReceivablesSummary->ar_61_90_days }}</td>
								<td>{{ $getAgingAccountReceivablesSummary->ar_90_days_up }}</td>
							</tr>
						</tbody>
					</table>
					<br>
				</div>
			</div>
		</div>
        {{-- Total Outstanding Balance --}}
    </div>

    @livewire('collection.index')
@endsection
