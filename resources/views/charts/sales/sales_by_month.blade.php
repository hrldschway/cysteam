<div class="card card-custom card-stretch gutter-b p-5">
	<div class="card-header border-0 pt-5 d-flex align-items-center justify-content-between">
		<h3 class="card-title align-items-start flex-column"> <span class="card-label font-weight-bolder text-dark"> Last 3 Months Sales </span> </h3>
	</div>
	<div class="card-body">
		<div id="chart-sales-by-month"></div>
	</div>
</div>
@push('scripts')
    <script>
        $(document).ready(function(e) {
            var options = {
				series: [{
				data: [400, 430, 448]
				}],
				chart: {
				type: 'bar',
				height: 350
				},
				plotOptions: {
				bar: {
					borderRadius: 4,
					horizontal: true,
				}
				},
				dataLabels: {
				enabled: false
				},
				xaxis: {
				categories: ['April', 'March', 'February'],
				}
			};

			rendersalesBydayByWeekChart(options);
        });

		function rendersalesBydayByWeekChart(options){
			var chart = new ApexCharts(document.querySelector("#chart-sales-by-month"), options);
			chart.render();
		}
    </script>
@endpush