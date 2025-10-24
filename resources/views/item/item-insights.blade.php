<div class="card card-custom gutter-b">
    <div class="card-header border-0 py-5">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label font-weight-bolder text-dark">Item Insights</span>
        </h3>
    </div>

    <div class="card-body pt-0">
        {{-- Quick Stats --}}
        <div class="row mb-7">
            <div class="col-md-4 mb-3">
                <div class="bg-light-primary rounded p-5 h-100">
                    <div class="d-flex align-items-center">
                        <span class="svg-icon svg-icon-primary svg-icon-3x mr-3">
                            <i class="flaticon2-box text-primary icon-2x"></i>
                        </span>
                        <div class="d-flex flex-column flex-grow-1">
                            <span class="text-dark-75 font-weight-bold font-size-sm">Available Stock</span>
                            <span class="text-dark font-weight-bolder font-size-h3">{{ formattedNumber($itemInsights['remainingStock'], 3) }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="bg-light-success rounded p-5 h-100">
                    <div class="d-flex align-items-center">
                        <span class="svg-icon svg-icon-success svg-icon-3x mr-3">
                            <i class="flaticon2-shopping-cart-1 text-success icon-2x"></i>
                        </span>
                        <div class="d-flex flex-column flex-grow-1">
                            <span class="text-dark-75 font-weight-bold font-size-sm">Last Sold Date</span>
                            <span class="text-dark font-weight-bold font-size-lg">{{ $itemInsights['lastSoldDate'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="bg-light-info rounded p-5 h-100">
                    <div class="d-flex align-items-center">
                        <span class="svg-icon svg-icon-info svg-icon-3x mr-3">
                            <i class="flaticon2-download text-info icon-2x"></i>
                        </span>
                        <div class="d-flex flex-column flex-grow-1">
                            <span class="text-dark-75 font-weight-bold font-size-sm">Last Purchase Date</span>
                            <span class="text-dark font-weight-bold font-size-lg">{{ $itemInsights['lastPurchaseDate'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sales Statistics --}}
        <div class="separator separator-dashed my-7"></div>
        
        <h5 class="font-weight-bold text-dark mb-5">Sales Statistics</h5>
        
        <div class="table-responsive">
            <table class="table table-head-custom table-vertical-center">
                <thead>
                    <tr class="text-uppercase">
                        <th class="pl-0 font-weight-bolder text-muted font-size-sm" style="min-width: 120px; border-top: none;">Period</th>
                        <th class="text-center font-weight-bolder text-muted font-size-sm" style="min-width: 100px; border-top: none;">
                            <span class="label label-light-primary label-inline font-weight-bolder py-2 px-3">7 Days</span>
                        </th>
                        <th class="text-center font-weight-bolder text-muted font-size-sm" style="min-width: 100px; border-top: none;">
                            <span class="label label-light-success label-inline font-weight-bolder py-2 px-3">14 Days</span>
                        </th>
                        <th class="text-center font-weight-bolder text-muted font-size-sm" style="min-width: 100px; border-top: none;">
                            <span class="label label-light-info label-inline font-weight-bolder py-2 px-3">21 Days</span>
                        </th>
                        <th class="text-center font-weight-bolder text-muted font-size-sm" style="min-width: 100px; border-top: none;">
                            <span class="label label-light-warning label-inline font-weight-bolder py-2 px-3">28 Days</span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="pl-0 py-5">
                            <div class="d-flex align-items-center">
                                <span class="svg-icon svg-icon-primary svg-icon-2x mr-2">
                                    <i class="flaticon2-chart2 text-primary"></i>
                                </span>
                                <span class="text-dark-75 font-weight-bolder font-size-lg">Total Sold</span>
                            </div>
                        </td>
                        <td class="text-center py-5">
                            <span class="text-dark-75 font-weight-bold font-size-h6">{{ round($itemInsights['last7DaysTotal'], 3) }}</span>
                        </td>
                        <td class="text-center py-5">
                            <span class="text-dark-75 font-weight-bold font-size-h6">{{ round($itemInsights['last14DaysTotal'], 3) }}</span>
                        </td>
                        <td class="text-center py-5">
                            <span class="text-dark-75 font-weight-bold font-size-h6">{{ round($itemInsights['last21DaysTotal'], 3) }}</span>
                        </td>
                        <td class="text-center py-5">
                            <span class="text-dark-75 font-weight-bold font-size-h6">{{ round($itemInsights['last28DaysTotal'], 3) }}</span>
                        </td>
                    </tr>
                    <tr class="bg-light-primary">
                        <td class="pl-0 py-5">
                            <div class="d-flex align-items-center">
                                <span class="svg-icon svg-icon-success svg-icon-2x mr-2">
                                    <i class="flaticon2-analytics text-success"></i>
                                </span>
                                <span class="text-dark-75 font-weight-bolder font-size-lg">Daily Average</span>
                            </div>
                        </td>
                        <td class="text-center py-5">
                            <span class="label label-primary label-inline font-weight-bold font-size-sm py-3 px-4">{{ round($itemInsights['last7DaysDailyAverage'], 3) }}</span>
                        </td>
                        <td class="text-center py-5">
                            <span class="label label-success label-inline font-weight-bold font-size-sm py-3 px-4">{{ round($itemInsights['last14DaysDailyAverage'], 3) }}</span>
                        </td>
                        <td class="text-center py-5">
                            <span class="label label-info label-inline font-weight-bold font-size-sm py-3 px-4">{{ round($itemInsights['last21DaysDailyAverage'], 3) }}</span>
                        </td>
                        <td class="text-center py-5">
                            <span class="label label-warning label-inline font-weight-bold font-size-sm py-3 px-4">{{ round($itemInsights['last28DaysDailyAverage'], 3) }}</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
