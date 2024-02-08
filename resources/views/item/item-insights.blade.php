<div class="card card-custom gutter-b">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">Item Insights</h3>
        </div>
    </div>

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12 table-responsive">
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <tbody>
                            <tr>
                                <td class="p-0" style="border: none;">
                                    <span class="font-semibold" style="text-transform: none;">Available stock:</span>
                                </td>
                                <td class="p-0" style="border: none;">
                                    <span class="font-medium">
                                        {{ $itemInsights['remainingStock'] }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="p-0" style="border: none;">
                                    <span class="font-semibold" style="text-transform: none;">Last sold date:</span>
                                </td>
                                <td class="p-0" style="border: none;">
                                    <span class="font-medium" style="text-transform: none;">
                                        {{ $itemInsights['lastSoldDate'] }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="p-0" style="border: none;">
                                    <span class="font-semibold" style="text-transform: none;">Last purchase date:</span>
                                </td>
                                <td class="p-0" style="border: none;">
                                    <span class="font-medium" style="text-transform: none;">
                                        {{ $itemInsights['lastPurchaseDate'] }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="col-md-12 table-responsive">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <th class="pb-0" style="border: none;">
                                    <h6 style="text-transform: none;">Last x days</h6>
                                </th>
                            </thead>
                            <thead>
                                <th class="pt-0"></th>
                                <th class="pt-0">7 Days</th>
                                <th class="pt-0">14 Days</th>
                                <th class="pt-0">21 Days</th>
                                <th class="pt-0">28 Days</th>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <span class="font-semibold">Total sold</span>
                                    </td>
                                    <td>
                                        <span>{{ round($itemInsights['last7DaysTotal'], 3) }}</span>
                                    </td>
                                    <td>
                                        <span>{{ round($itemInsights['last14DaysTotal'], 3) }}</span>
                                    </td>
                                    <td>
                                        <span>{{ round($itemInsights['last21DaysTotal'], 3) }}</span>
                                    </td>
                                    <td>
                                        <span>{{ round($itemInsights['last28DaysTotal'], 3) }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <span class="font-semibold">Average</span>
                                    </td>
                                    <td>
                                        <span>{{ round($itemInsights['last7DaysDailyAverage'], 3) }}</span>
                                    </td>
                                    <td>
                                        <span>{{ round($itemInsights['last14DaysDailyAverage'], 3) }}</span>
                                    </td>
                                    <td>
                                        <span>{{ round($itemInsights['last21DaysDailyAverage'], 3) }}</span>
                                    </td>
                                    <td>
                                        <span>{{ round($itemInsights['last28DaysDailyAverage'], 3) }}</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
