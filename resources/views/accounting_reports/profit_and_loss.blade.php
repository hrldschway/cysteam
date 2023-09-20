@extends('layouts.admin')

@section('title', 'Profit and Loss Statement')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Profit and Loss Statement</a>
    </li>
@endsection

@section('content')
    
<div class="card">
	<!--begin::Header-->
	<div class="card-header card-header-stretch">
		<!--begin::Title-->
		<div class="card-title">
			<h3 class="m-0 text-gray-800">Profit and Loss Statement</h3>
		</div>
		<!--end::Title-->
		<!--begin::Toolbar-->
		{{-- <div class="card-toolbar m-0">
			<!--begin::Tab nav-->
			<ul class="nav nav-stretch fs-5 fw-bold nav-line-tabs border-transparent" role="tablist">
				<li class="nav-item" role="presentation">
					<a id="kt_referrals_year_tab" class="nav-link text-active-gray-800 active" data-bs-toggle="tab" role="tab" href="">This Year</a>
				</li>
				<li class="nav-item" role="presentation">
					<a id="kt_referrals_2019_tab" class="nav-link text-active-gray-800 me-4" data-bs-toggle="tab" role="tab" href="#kt_referrals_2">2022</a>
				</li>
				<li class="nav-item" role="presentation">
					<a id="kt_referrals_2018_tab" class="nav-link text-active-gray-800 me-4" data-bs-toggle="tab" role="tab" href="#kt_referrals_3">2021</a>
				</li>
				<li class="nav-item" role="presentation">
					<a id="kt_referrals_2017_tab" class="nav-link text-active-gray-800 ms-8" data-bs-toggle="tab" role="tab" href="#kt_referrals_4">2020</a>
				</li>
				<li class="nav-item" role="presentation">
					<a id="kt_referrals_2017_tab" class="nav-link text-active-gray-800 ms-8" data-bs-toggle="tab" role="tab" href="#kt_referrals_4">2019</a>
				</li>
			</ul>
			<!--end::Tab nav-->
		</div> --}}
		<!--end::Toolbar-->
	</div>
	<!--end::Header-->
	<!--begin::Tab Content-->
	<div id="kt_referred_users_tab_content" class="tab-content">
		<!--begin::Tab panel-->
		<div id="kt_referrals_1" class="card-body p-0 tab-pane fade show active" role="tabpanel">
			<div class="table-responsive">
				<!--begin::Table-->
				<table class="table table-flush align-middle table-row-bordered table-row-solid gy-4 gs-9">
					<!--begin::Thead-->
					<thead class="border-gray-200 fs-5 fw-bold bg-lighten">
						<tr>
							<th class="min-w-175px ps-9">Month</th>
							<th class="min-w-150px px-0">Total Sales</th>
							<th class="min-w-350px">Total Expenses</th>
							<th class="min-w-125px">Profit and Loss</th>
							<th class="min-w-125px text-center"></th>
						</tr>
					</thead>
					<!--end::Thead-->
					<!--begin::Tbody-->
					<tbody class="fs-6 fw-bold text-gray-600">
						{{-- {{ dd($monthlyReports) }} --}}
						@foreach ($monthlyReports['monthly'] as $monthlyReport)
							<tr>
								<td class="ps-9">{{ $monthlyReport['month'] }}</td>
								<td class="ps-0">@money($monthlyReport['total_sales'] ?? 0, 'PHP')</td>
								<td>@money($monthlyReport['total_expenses'] ?? 0, 'PHP')</td>
								<td class="text-{{ $monthlyReport['net_profit_loss'] > 0 ? 'success' : 'danger' }}">@money($monthlyReport['net_profit_loss'] ?? 0, 'PHP')</td>
								<td class="text-center">
									<button class="btn btn-light btn-sm btn-active-light-primary">Details</button>
								</td>
							</tr>
						@endforeach
						<tr>
							<td class="ps-9">Total</td>
							<td class="ps-0">@money($monthlyReports['summary']['totalSalesYear'] ?? 0, 'PHP')</td>
							<td class="ps-0">@money($monthlyReports['summary']['totalExpensesYear'] ?? 0, 'PHP')</td>
							<td class="text-{{ $monthlyReports['summary']['totalNetProfitLossYear'] > 0 ? 'success' : 'danger' }}">@money($monthlyReports['summary']['totalNetProfitLossYear'] ?? 0, 'PHP')</td>
							<td class="text-center">
								
							</td>
						</tr>

						
					</tbody>
					<!--end::Tbody-->
				</table>
				<!--end::Table-->
			</div>
		</div>
		<!--end::Tab panel-->
	</div>
	<!--end::Tab Content-->
</div>
@endsection
