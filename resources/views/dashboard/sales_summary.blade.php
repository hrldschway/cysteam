@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="col-xl-12 d-flex">
    <div class="col-xl-12">
		<div class="row">
			<div class="col-xl-6">
				@include('charts.sales.sales_by_month')
			</div>
			<div class="col-xl-6">
				
			</div>
		</div>
	</div>

</div>
<div class="row">
	<div class="col-xl-12">
		@include('charts.sales.sales_by_week_by_month')
	</div>
</div>
@endsection

@section('scripts')
@endsection