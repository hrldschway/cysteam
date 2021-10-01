<div class="row">
    <div class="col-xl-4">
        <div class="card card-custom card-stretch gutter-b">
            <!--begin::Header-->
            <div class="card-header align-items-center border-0 mt-4">
                <h3 class="card-title align-items-start flex-column">
                    <span class="font-weight-bolder text-dark">Sales by Category Chart</span>
                    <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                </h3>
            </div>
            <!--end::Header-->
            <!--begin::Body-->
            <div class="card-body pt-2">
                <div id="category_chart" style="height: 300px;"></div>
            </div>
            <!--end::Body-->
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card card-custom card-stretch gutter-b">
            <!--begin::Header-->
            <div class="card-header align-items-center border-0 mt-4">
                <h3 class="card-title align-items-start flex-column">
                    <span class="font-weight-bolder text-dark">Sales by Section Chart</span>
                    <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                </h3>
            </div>
            <!--end::Header-->
            <!--begin::Body-->
            <div class="card-body pt-2">
                <div id="section_chart" style="height: 300px;"></div>
            </div>
            <!--end::Body-->
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card card-custom card-stretch gutter-b">
            <!--begin::Header-->
            <div class="card-header align-items-center border-0 mt-4">
                <h3 class="card-title align-items-start flex-column">
                    <span class="font-weight-bolder text-dark">Sales by Brand Chart</span>
                    <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                </h3>
            </div>
            <!--end::Header-->
            <!--begin::Body-->
            <div class="card-body pt-2">
                <div id="brand_chart" style="height: 300px;"></div>
            </div>
            <!--end::Body-->
        </div>
    </div>
</div>

@section('scripts')
<script>
    const chart1 = new Chartisan({
        el: '#category_chart',
        url: "@chart('category_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
        hooks: new ChartisanHooks()
            .colors(['#957DAD', '#D291BC', '#BCE5E2', '#F7A8B2', '#90DAD9', '#A09CF3', '#ADEAC3', '#FF6961', '#836853', '#EED8A8', '#BDC6AF'])
            .datasets([{
                type: 'pie',
                radius: ['40%', '80%']
            }, ])
            .axis(false)
            .tooltip()
    });

    const chart2 = new Chartisan({
        el: '#section_chart',
        url: "@chart('section_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
        hooks: new ChartisanHooks()
            .colors(['#957DAD', '#D291BC', '#BCE5E2', '#F7A8B2', '#90DAD9', '#A09CF3', '#ADEAC3', '#FF6961', '#836853', '#EED8A8', '#BDC6AF'])
            .datasets([{
                type: 'pie',
                radius: ['40%', '80%']
            }, ])
            .axis(false)
            .tooltip()
    });

    const chart3 = new Chartisan({
        el: '#brand_chart',
        url: "@chart('brand_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
        hooks: new ChartisanHooks()
            .colors(['#957DAD', '#D291BC', '#BCE5E2', '#F7A8B2', '#90DAD9', '#A09CF3', '#ADEAC3', '#FF6961', '#836853', '#EED8A8', '#BDC6AF'])
            .datasets([{
                type: 'pie',
                radius: ['40%', '80%']
            }, ])
            .axis(false)
            .tooltip()
    });
</script>
@endsection