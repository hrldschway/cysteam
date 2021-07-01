<div class="col-xl-6">
    <div class="card card-custom gutter-b">
        <div class="card-body">
            <div class="font-weight-bold text-muted  font-size-h4 d-flex justify-content-between mb-4 border-bottom">
                <span>Total Sales by Salespersons</span>
                <span>@money($totalGrossProfit ?? 0, 'PHP')</span>
            </div>
            <div>
                <ul class="nav nav-tabs d-flex justify-content-end" id="myTab" role="tablist">
                    <li class="nav-item">
                      <a class="nav-link" id="list-1-tab" data-toggle="tab" href="#list-1" role="tab" aria-controls="list-1" aria-selected="false">List</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link active" id="chart-1-tab" data-toggle="tab" href="#chart-1" role="tab" aria-controls="chart-1" aria-selected="true">Graph</a>
                    </li>
                </ul>
            </div>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade" role="tabpanel" aria-labelledby="home-tab" id="list-1">
                    <table class="table table-hover table-responsive-md border-bottom-0 table-separate table-head-custom table-checkable dataTable no-footer dtr-inline mt-4">
                        <tbody>
                            @foreach ($users as $user)
                            <tr class="d-flex align-items-center justify-content-between">
                                <td class="d-flex align-items-center p-1 border-bottom-0">
                                    @if((method_exists($user, 'thumbnails') && $user->thumbnails()->isNotEmpty()))
                                    <img src="{{ $user->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center"
                                        style="height: 30px">
                                    @else
                                    <div class="symbol symbol-30 symbol-light-success">
                                        <div class="symbol-label">
                                            {{ strToUpper(substr($user->name, 0, 3)) }}
                                        </div>
                                    </div>
                                    @endif
                                    <div>
                                        <span
                                            class="font-size-lg text-dark-75 primary font-weight-bolder ml-3">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="p-1 border-bottom-0">
                                    <div class=" font-weight-bold text-dark-50 font-size-base">
                                        @money($user->salesperson_gross_profit ?? 0, 'PHP')
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="tab-pane fade show active" role="tabpanel" aria-labelledby="profile-tab" id="chart-1">
                    <div class="mt-4" id="sales_by_salesperson_chart" style="height: 280px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>