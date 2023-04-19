<div class="card card-custom mb-8">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Inventory Withdrawal Insights
            </h3>
        </div>
    </div>
    <div class="card-body py-3">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12 table-responsive">
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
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
                                    <span class="font-bold">Total Withdrew</span>
                                </td>
                                <td>
                                    <span>{{ round($inventoryWithdrawalItemInsights['last7DaysTotal'], 3) }}</span>
                                </td>
                                <td>
                                    <span>{{ round($inventoryWithdrawalItemInsights['last14DaysTotal'], 3) }}</span>
                                </td>
                                <td>
                                    <span>{{ round($inventoryWithdrawalItemInsights['last21DaysTotal'], 3) }}</span>
                                </td>
                                <td>
                                    <span>{{ round($inventoryWithdrawalItemInsights['last28DaysTotal'], 3) }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="font-bold">Average</span>
                                </td>
                                <td>
                                    <span>{{ round($inventoryWithdrawalItemInsights['last7DaysDailyAverage'], 3) }}</span>
                                </td>
                                <td>
                                    <span>{{ round($inventoryWithdrawalItemInsights['last14DaysDailyAverage'], 3) }}</span>
                                </td>
                                <td>
                                    <span>{{ round($inventoryWithdrawalItemInsights['last21DaysDailyAverage'], 3) }}</span>
                                </td>
                                <td>
                                    <span>{{ round($inventoryWithdrawalItemInsights['last28DaysDailyAverage'], 3) }}</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>