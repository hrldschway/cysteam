<div class="col-xl-6">
    <div class="card card-custom gutter-b">
        <div class="card-body">
            <div class="font-weight-bold text-muted  font-size-h4 d-flex justify-content-between mb-4 border-bottom">
                <span>Total Sales by Principals</span>
                <span>@money($suppliersTotalSales ?? 0 , 'PHP')</span>
            </div>
            <div class="card-body pt-2">
                <div id="sales_by_principal_chart" style="height: 280px;"></div>
            </div>
            {{-- <table class="table table-hover table-responsive-md border-bottom-0 table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                <tbody>
                    @foreach ($suppliers as $supplier)
                    <tr class="d-flex align-items-center justify-content-between">
                        <td class="d-flex align-items-center p-1 border-bottom-0">
                            <div class="symbol symbol-30 mr-3 symbol-light-success">
                                <div class="symbol-label">
                                    {{ strToUpper(substr($supplier->name, 0, 3)) }}
                                </div>
                            </div>
                            <div>
                                <span
                                    class="font-size-lg text-dark-75 primary font-weight-bolder">{{ $supplier->name }}</span>
                            </div>
                        </td>
                        <td class="p-1 border-bottom-0">
                            <div class=" font-weight-bold text-dark-50 font-size-base">
                                @money($supplier->total_sales ?? 0, 'PHP')
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table> --}}
        </div>
    </div>
</div>

@section('scripts')
    <script>
        const chart = new Chartisan({
            el: '#sales_by_principal_chart',
            url: "@chart('sales_by_principal_chart')" + "?start={{ request()->input('start') }}&end={{ request()->input('end') }}",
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