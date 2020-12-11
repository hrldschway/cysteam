@extends('layouts.admin')

@section('title', 'Create Shelve')

@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-header">
            <div class="card-title">
                <h3 class="card-label">
                   Sales Report
                </h3>
            </div>
        </div>
        <div class="card-body">
            <div id="placeholder" style="height: 300px;"></div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    $(function(){

        var data = GenerateSeries(0);

		function GenerateSeries(added) {
			var data = [];
			var start = 100 + added;
			var end = 200 + added;

			for (var i = 1; i <= 20; i++) {
				var d = Math.floor(Math.random() * (end - start + 1) + start);
				data.push([i, d]);
				start++;
				end++;
			}

			return data;
		}

        var data = [[0, 11],[1, 15],[2, 25],[3, 24],[4, 13],[5, 18],[0, 11],[1, 15],[2, 25],[3, 24],[4, 13],[5, 18]];
        var sales_summary = [{ label: "2012 Average Temperature", data: data}];
        var ticks = [[0, "Jan"], [1, "Feb"], [2, "Mar"], [3, "Apr"],[4, "May"], [5, "Jun"], [6, "Jul"], [7, "Aug"], [8, "Sep"], [9, "Oct"], [10, "Nov"], [11, "Dec"]];
		var options = {
			colors: [KTApp.getSettings()['colors']['theme']['base']["success"], KTApp.getSettings()['colors']['theme']['base']["primary"]],
			series: {
				bars: {
					show: true
				}
			},
			bars: {
				barWidth: 0.1,
				lineWidth: 0, // in pixels
				shadowSize: 0,
				align: 'left'
            },
            
            xaxis: {
                axisLabel: "Month",
                axisLabelUseCanvas: true,
                axisLabelFontSizePixels: 12,
                axisLabelFontFamily: 'Verdana, Arial',
                axisLabelPadding: 1,
                ticks: ticks
            },
			grid: {
				tickColor: "#eee",
				borderColor: "#eee",
				borderWidth: 1
			}
		};

		$.plot($("#placeholder"), sales_summary, options);
        
    });
</script>
@endsection


