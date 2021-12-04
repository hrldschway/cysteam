<h3 class="align-items-start flex-column">
    <span class="font-size-h6 font-weight-bold text-dark">This Month</span>
</h3>
<div class="card card-custom gutter-b p-5">
    <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center mr-2">
            <div>
                <i class="la la-money-bill-wave text-success font-size-h6"></i>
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
                <i class="la la-money-bill-wave text-success font-size-h6"></i>
                <span class="font-size-h6 text-dark-75 primary font-weight-normal">Avg sales per day</span>
            </div>
        </div>
        <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
            @money($averageSales ?? 0, 'PHP') 
        </div>
    </div>
    <div class="border my-5"></div>
    <div class="d-flex align-items-center justify-content-between mt-2">
        <div class="d-flex align-items-center mr-2">
            <div>
                <i class="la la-money-bill-wave text-warning font-size-h6"></i>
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
                <i class="la la-money-bill-wave text-warning font-size-h6"></i>
                <span class="font-size-h6 text-dark-75 primary font-weight-normal">Avg Purchases & Expenses</span>
            </div>
        </div>
        <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
            @money($averageExpenses ?? 0, 'PHP') 
        </div>
    </div>

    <div class="border my-5"></div>
    <div class="d-flex align-items-center justify-content-between mt-2">
        <div class="d-flex align-items-center mr-2">
            <div>
                <i class="la la-money-bill-wave text-primary font-size-h6"></i>
                <span class="font-size-h6 text-dark-75 primary font-weight-normal">Total Disbursed</span>
            </div>
        </div>
        <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
            @money($disbursed ?? 0, 'PHP') 
        </div>
    </div>
</div>