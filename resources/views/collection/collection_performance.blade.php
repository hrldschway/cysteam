@extends('layouts.admin')

@section('title', 'Collection')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
		<a href="{{ route('collections.index') }}" class="text-dark">Overview</a>
    </li>
    
    <li class="breadcrumb-item">
        <a href="{{ route('collections.statementOfAccounts') }}" class="text-dark">All Transactions</a>
    </li>

	<li class="breadcrumb-item">
        <a class="text-muted" href="{{ route('collections.collectionPerformance') }}">Collection Performance</a>
    </li>
@endsection

@section('content')
	<div class="row">
		<div class="col-xl-12">
			<div class="card card-custom  gutter-b">
				<div class="card-header flex-wrap">
					<div class="card-title">
						<h3 class="card-label">Last 30 days</h3>
					</div>
				</div>
                <div class="card-body">
					<div class="mt-4" id="collection_performance_daily" style="height: 280px;"></div>
				</div>
			</div>
		</div>
	</div>
@endsection

@section('scripts')
    <script>
        const chart = new Chartisan({
            el: '#collection_performance_daily',
            url: "@chart('collection_performance_daily')",
            hooks: new ChartisanHooks()
				.colors(['#ff6961', '#F5BB09', '#2BA606', '#2587be'])
                .datasets([
					{
						type: 'bar',
						smooth: false,
						lineStyle: { width: 2 },
						symbolSize: 7,
						animationEasing: 'cubicInOut',
					},
					{
						type: 'bar',
						smooth: false,
						lineStyle: { width: 2 },
						symbolSize: 7,
						animationEasing: 'cubicInOut',
					},
					{
						type: 'bar',
						smooth: false,
						lineStyle: { width: 2 },
						symbolSize: 7,
						animationEasing: 'cubicInOut',
					},
					{
						type: 'bar',
						smooth: false,
						lineStyle: { width: 2 },
						symbolSize: 7,
						animationEasing: 'cubicInOut',
					},
				])
                .axis(true)
                .tooltip()
        });
		
    </script>
@endsection