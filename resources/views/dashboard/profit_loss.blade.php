<h3 class="align-items-start flex-column">
    <span class="font-size-h6 font-weight-bold text-dark">Profit & Loss Statement</span>
</h3>
<div class="card card-custom gutter-b p-5">
	<div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center mr-2">
            <div>
                <span class="font-size-h6 text-dark primary font-weight-normal">This Month</span>
            </div>
        </div>
        <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
            
        </div>
    </div>
    <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center mr-2">
            <div>
                <i class="la la-money-bill-wave text-success font-size-h6"></i>
                <span class="font-size-h6 text-dark-75 primary font-weight-normal">Total Revenues</span>
            </div>
        </div>
        <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
            @money($profitAndLostThisMonth['total_sales'] ?? 0, 'PHP') 
        </div>
    </div>
    
    <div class="d-flex align-items-center justify-content-between mt-2">
        <div class="d-flex align-items-center mr-2">
            <div>
                <i class="la la-money-bill-wave text-success font-size-h6"></i>
                <span class="font-size-h6 text-dark-75 primary font-weight-normal">Total Expenses</span>
            </div>
        </div>
        <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
            @money($profitAndLostThisMonth['total_expenses'] ?? 0, 'PHP') 
        </div>
    </div>
	<div class="d-flex align-items-center justify-content-between mt-2">
        <div class="d-flex align-items-center mr-2">
            <div>
                <i class="la la-money-bill-wave text-success font-size-h6"></i>
                <span class="font-size-h6 text-dark-75 primary font-weight-normal">Net Profit/Loss</span>
            </div>
        </div>
        <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
            @money($profitAndLostThisMonth['net_profit_loss'] ?? 0, 'PHP') 
        </div>
    </div>
    <div class="border my-5"></div>
	<div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center mr-2">
            <div>
                <span class="font-size-h6 text-dark primary font-weight-normal">Last Month</span>
            </div>
        </div>
        <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
            
        </div>
    </div>
    <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center mr-2">
            <div>
                <i class="la la-money-bill-wave text-success font-size-h6"></i>
                <span class="font-size-h6 text-dark-75 primary font-weight-normal">Total Revenues</span>
            </div>
        </div>
        <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
            @money($profitAndLostLastMonth['total_sales'] ?? 0, 'PHP') 
        </div>
    </div>
    
    <div class="d-flex align-items-center justify-content-between mt-2">
        <div class="d-flex align-items-center mr-2">
            <div>
                <i class="la la-money-bill-wave text-success font-size-h6"></i>
                <span class="font-size-h6 text-dark-75 primary font-weight-normal">Total Expenses</span>
            </div>
        </div>
        <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
            @money($profitAndLostLastMonth['total_expenses'] ?? 0, 'PHP') 
        </div>
    </div>
	<div class="d-flex align-items-center justify-content-between mt-2">
        <div class="d-flex align-items-center mr-2">
            <div>
                <i class="la la-money-bill-wave text-success font-size-h6"></i>
                <span class="font-size-h6 text-dark-75 primary font-weight-normal">Net Profit/Loss</span>
            </div>
        </div>
        <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
            @money($profitAndLostLastMonth['net_profit_loss'] ?? 0, 'PHP') 
        </div>
    </div>
    
</div>