<div class="row">
    <div class="col-xl-12">
        <div class="card card-custom card-stretch gutter-b">
            <div class="card-header align-items-center border-0 mt-4">
                <h3 class="card-title align-items-start flex-column">
                    <span class="font-weight-bolder text-dark">Monthly Transactions Comparison</span>
                    <span class="text-muted mt-2 font-weight-normal font-size-sm">Current Year vs Previous Year</span>
                </h3>
            </div>
            <div class="card-body pt-0">
                <div id="monthly_year_comparison_chart" style="height: 400px;"></div>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table table-borderless table-vertical-center">
                        <thead>
                            <tr>
                                <th class="p-0 min-w-100px font-weight-bolder text-dark">Month</th>
                                <th class="p-0 min-w-150px text-right font-weight-bolder text-dark">Current Year</th>
                                <th class="p-0 min-w-150px text-right font-weight-bolder text-dark">Previous Year</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $currentYear = now()->year;
                                $previousYear = $currentYear - 1;
                                $months = [
                                    1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                                    5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                                    9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
                                ];
                            @endphp
                            @foreach($months as $monthNum => $monthName)
                                @php
                                    $currentYearSales = \App\Models\Cart::whereYear('receipt_date', $currentYear)
                                        ->whereMonth('receipt_date', $monthNum)
                                        ->where('state', \App\Enums\CartState::COMPLETED)
                                        ->sum('total_sales');
                                    
                                    $previousYearSales = \App\Models\Cart::whereYear('receipt_date', $previousYear)
                                        ->whereMonth('receipt_date', $monthNum)
                                        ->where('state', \App\Enums\CartState::COMPLETED)
                                        ->sum('total_sales');
                                @endphp
                                <tr>
                                    <td class="pl-0 py-4">
                                        <span class="text-dark-75 font-weight-normal d-block font-size-sm">{{ $monthName }}</span>
                                    </td>
                                    <td class="text-right pr-0 py-4">
                                        <span class="text-dark-75 font-weight-bolder d-block font-size-sm">@money($currentYearSales, 'PHP')</span>
                                    </td>
                                    <td class="text-right pr-0 py-4">
                                        <span class="text-dark-75 font-weight-normal d-block font-size-sm">@money($previousYearSales, 'PHP')</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
