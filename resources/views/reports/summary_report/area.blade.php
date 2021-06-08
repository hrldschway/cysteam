<div class="col-xl-6">
    <div class="card card-custom gutter-b">
        <div class="card-body">
            <div class="font-weight-bold text-muted  font-size-h4 d-flex justify-content-between mb-4 border-bottom">
                <span>Total Sales by Areas</span>
                <span>@money($areasTotalSales ?? 0 , 'PHP')</span>
            </div>

            <div>
                <ul class="nav nav-tabs d-flex justify-content-end" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="list-4-tab" data-toggle="tab" href="#list-4" role="tab"
                            aria-controls="list-4" aria-selected="true">List</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="chart-4-tab" data-toggle="tab" href="#chart-4" role="tab"
                            aria-controls="chart-4" aria-selected="false">Graph</a>
                    </li>
                </ul>
            </div>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" role="tabpanel" aria-labelledby="home-tab" id="list-4">
                    <table
                        class="table table-hover table-responsive-md border-bottom-0 table-separate table-head-custom table-checkable dataTable no-footer dtr-inline mt-4">
                        <tbody>
                            @foreach ($municipalities as $key => $municipality)
                            <tr class="d-flex align-items-center justify-content-between">
                                <td class="d-flex align-items-center p-1 border-bottom-0">
                                    <i class="fa fa-genderless text-primary icon-xl mr-2"></i>
                                    <div>
                                        <span
                                            class="font-size-lg text-dark-75 primary font-weight-bolder">{{  $municipality['name'] }}</span>
                                    </div>
                                </td>
                                <td class="p-1 border-bottom-0">
                                    <div class=" font-weight-bold text-dark-50 font-size-base">
                                        @money($municipality['sales'] ?? 0, 'PHP')
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="tab-pane fade" role="tabpanel" aria-labelledby="profile-tab" id="chart-4">
                    <div class="mt-4" id="sales_by_area_chart" style="height: 280px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>
