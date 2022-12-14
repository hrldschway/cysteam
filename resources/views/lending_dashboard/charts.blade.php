<div class="row">
    <div class="col-xl-12">
        <div class="card card-stretch gutter-b">
            <div class="card-header align-items-center border-0 mt-4">
                <h3 class="align-items-start flex-column">
                    <span class="font-weight-bolder text-dark">Loans Released</span>
                </h3>
            </div>
            <div class="px-1">
                <div id="loans_release_chart" style="height: 300px; width:auto;"></div>
            </div>
        </div>
    </div>
</div>

@push ('script')
<script>
    const chart3 = new Chartisan({
        el: '#loans_release_chart',
        url: "@chart('loans_release_chart')",
        hooks: new ChartisanHooks()
            .colors(['#34eb59', '#ff6961'])
            .datasets([
                {
                type: 'line',
                smooth: false,
                lineStyle: { width: 2 },
                symbolSize: 7,
                animationEasing: 'cubicInOut',
                areaStyle: {
                        opacity: 0.8,
                        color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                            offset: 0,
                            color: 'rgba(52, 235, 89, .5)'
                        }, {
                            offset: 1,
                            color: 'rgba(52, 235, 89, .5)'
                        }])
                    }
                },
                {
                type: 'line',
                smooth: false,
                lineStyle: { width: 2 },
                symbolSize: 7,
                animationEasing: 'cubicInOut',
                areaStyle: {
                        opacity: 0.8,
                        color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                            offset: 0,
                            color: 'rgba(255, 105, 97, .9)'
                        }, {
                            offset: 1,
                            color: 'rgba(255, 105, 97, .9)'
                        }])
                    }
                },
            ])
            .axis(true)
            .tooltip()
            .legend()
    });
</script>
@endpush