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

			$.ajax({
				type: "GET",
				url: "/charts/sales/last-three-months-sales",
				data: { 
						_token: $('input[name="_token"]').val()
					}
				}).done(function( data ) {
					rendersalesBydayByWeekChart(data);
			});
        });

		function rendersalesBydayByWeekChart(data){
			var options = {
					series: [{
						name: 'Sales',
						data: data.sales.map(parseFloat)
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
						categories: data.months,
						labels: {
							formatter: function (value) {
								if (value >= 1000000000) {
									return '₱' + (value / 1000000000).toFixed(1) + 'B';
								}

								if (value >= 1000000) {
									return '₱' + (value / 1000000).toFixed(1) + 'M';
								}
								if (value >= 1000) {
									return '₱' + (value / 1000).toFixed(1) + 'K';
								}
								return value.toString();
								
								// var nvalue = value/1000;
								// return '₱' + nvalue + 'k'; //.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							}
						},
					},yaxis: [
					{
						labels: {
							formatter: function (value) {
								if(typeof value === "number") {
									return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
								}else{
									return value;
								}
								
							}
						},
					}]
				};

			var chart = new ApexCharts(document.querySelector("#chart-sales-by-month"), options);
			chart.render();
		}
    </script>
@endpush