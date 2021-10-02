
<div class="font-size-h3 font-weight-bold text-align-center mb-5">Today's Statistic</div>

<div class="row">
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h5 mb-0 mt-0 d-block">@money($receivables ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">Receivable</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h5 mb-0 mt-0 d-block">@money($payables ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">Payable</span>
            </div>
        </div>
    </div>

    <div class="col-xl-2">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h5 mb-0 mt-0 d-block">@money($expenses ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">Expenses</span>
            </div>
        </div>
    </div>

    <div class="col-xl-2">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h5 mb-0 mt-0 d-block">{{ number_format($newCustomers) }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">New Customer</span>
            </div>
        </div>
    </div>
{{-- </div>

<div class="row"> --}}
    <div class="col-xl-2">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h5 mb-0 mt-0 d-block">{{ number_format($availableProducts) }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">Products Available</span>
            </div>
        </div>
    </div>
    <div class="col-xl-2">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h5 mb-0 mt-0 d-block">{{ number_format($productsReturned) }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">Products Return</span>
            </div>
        </div>
    </div>

    <div class="col-xl-2">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h5 mb-0 mt-0 d-block">{{ number_format($expiredProducts) }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">Expired Product</span>
            </div>
        </div>
    </div>

    <div class="col-xl-2">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h5 mb-0 mt-0 d-block">{{ number_format($purchaseRequests) }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">Purchase Request</span>
            </div>
        </div>
    </div>

    <div class="col-xl-2">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h5 mb-0 mt-0 d-block">{{ number_format($purchaseOrders) }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">Purchase Order</span>
            </div>
        </div>
    </div>

    <div class="col-xl-2">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h5 mb-0 mt-0 d-block">{{ number_format($totalItemSold) }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">Total Items Sold</span>
            </div>
        </div>
    </div>

    <div class="col-xl-2">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h5 mb-0 mt-0 d-block">@money($totalPurchase ?? 0 , 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">Total Purchase</span>
            </div>
        </div>
    </div>
</div>