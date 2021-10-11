<div class="card card-custom gutter-b p-5">
    <h3 class="card-title align-items-start flex-column">
        <span class="font-size-h5 font-weight-bold text-dark">Today's Statistic</span>
    </h3>
    <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center mr-2">
            <div>
                <i class="la la-coins text-info font-size-h5"></i>
                <span class="font-size-h6 text-dark-75 primary font-weight-normal">Receivables</span>
            </div>
        </div>
        <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
            @money($receivables ?? 0, 'PHP')
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between mt-2">
        <div class="d-flex align-items-center mr-2">
            <div>
                <i class="la la-credit-card text-danger font-size-h5"></i>
                <span class="font-size-h6 text-dark-75 primary font-weight-normal">Payables</span>
            </div>
        </div>
        <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
            @money($payables ?? 0, 'PHP')
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between mt-2">
        <div class="d-flex align-items-center mr-2">
            <div>
                <i class="la la-money-bill text-primary font-size-h5"></i>
                <span class="font-size-h6 text-dark-75 primary font-weight-normal">Expenses</span>
            </div>
        </div>
        <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
            @money($expenses ?? 0, 'PHP')
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between mt-2">
        <div class="d-flex align-items-center mr-2">
            <div>
                <i class="la la-user text-primary font-size-h5"></i>
                <span class="font-size-h6 text-dark-75 primary font-weight-normal">New Customer</span>
            </div>
        </div>
        <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
            {{ number_format($newCustomers) }}
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between mt-2">
        <div class="d-flex align-items-center mr-2">
            <div>
                <i class="la la-check-circle text-success font-size-h5"></i>
                <span class="font-size-h6 text-dark-75 primary font-weight-normal">Products Available</span>
            </div>
        </div>
        <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
            {{ number_format($availableProducts) }}
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between mt-2">
        <div class="d-flex align-items-center mr-2">
            <div>
                <i class="la la-clipboard-list text-warning font-size-h5"></i>
                <span class="font-size-h6 text-dark-75 primary font-weight-normal">Purchase Request (Review)</span>
            </div>
        </div>
        <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
            {{ number_format($purchaseRequests) }}
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between mt-2">
        <div class="d-flex align-items-center mr-2">
            <div>
                <i class="la la-clipboard-check text-warning font-size-h5"></i>
                <span class="font-size-h6 text-dark-75 primary font-weight-normal">Purchase Order</span>
            </div>
        </div>
        <div class="label label-light label-inline font-weight-bold text-dark-50 py-4 px-3 font-size-h6">
            {{ number_format($purchaseOrders) }}
        </div>
    </div>
</div>