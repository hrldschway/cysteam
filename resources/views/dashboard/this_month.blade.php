<div class="card card-custom gutter-b p-5">
    <h3 class="card-title align-items-start flex-column">
        <span class="font-size-h6 font-weight-bold text-dark">This Month</span>
    </h3>

    <div class="p-2 rounded" style="background-color: rgba(52, 235, 89, .7)">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center mr-2">
                <div>
                    <i class="la la-money-bill-wave text-warning font-size-h6"></i>
                    <span class="font-size-h6 text-dark-75 primary font-weight-normal">Total Sales</span>
                </div>
            </div>
            <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
                @money($totalSalesThisMonth ?? 0, 'PHP') 
            </div>
        </div>
    
        <div class="d-flex align-items-center justify-content-between mt-2">
            <div class="d-flex align-items-center mr-2">
                <div>
                    <i class="la la-money-bill-wave text-warning font-size-h6"></i>
                    <span class="font-size-h6 text-dark-75 primary font-weight-normal">Avg sales per day</span>
                </div>
            </div>
            <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
                @money($averageSales ?? 0, 'PHP') 
            </div>
        </div>
    </div>

    <div class="bg-light-warning p-2 rounded mt-4">
        <div class="d-flex align-items-center justify-content-between mt-2">
            <div class="d-flex align-items-center mr-2">
                <div>
                    <i class="la la-money-bill-wave text-primary font-size-h6"></i>
                    <span class="font-size-h6 text-dark-75 primary font-weight-normal">Purchases & Expenses</span>
                </div>
            </div>
            <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
                @money($sumOfExpensesAndPurchases ?? 0, 'PHP') 
            </div>
        </div>

        <div class="d-flex align-items-center justify-content-between mt-2">
            <div class="d-flex align-items-center mr-2">
                <div>
                    <i class="la la-money-bill-wave text-primary font-size-h6"></i>
                    <span class="font-size-h6 text-dark-75 primary font-weight-normal">Avg Purchases & Expenses</span>
                </div>
            </div>
            <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
                @money($averageExpenses ?? 0, 'PHP') 
            </div>
        </div>
    </div>
</div>