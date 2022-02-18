<div class="col-lg-6 col-xxl-4 order-1 order-xxl-2">
    <div class="card card-custom gutter-b card-stretch pb-5">
        <div class="card-header border-0">
        <h3 class="card-title font-weight-bolder text-dark">Expected Delivery Today</h3>
        </div>
        @if ($deliveryTodays->isNotEmpty())
        <div class="mb-5">
            @foreach ($deliveryTodays as $deliveryToday )
            <div class="d-flex align-items-center px-7 py-2">
                <span class="bullet bullet-bar bg-success align-self-stretch mr-5"></span>
                <div class="d-flex">
                    <a href="{{ route('purchaseOrders.show', $deliveryToday->id) }}" class="text-primary-75 text-hover-primary font-weight-bold font-size-lg">
                        {{ $deliveryToday->name }} 
                    </a>
                    <span class="text-muted">({{ $deliveryToday->purchase_order_no }})</span>
                </div>
            </div>
         @endforeach
        </div>
        @else
        <div class="d-flex flex-column justify-content-center align-items-center">
            <img src="metronic/media/client-logos/no-delivery.png" alt="No expected delivery" />
        </div>
        @endif
         @if(method_exists($deliveryTodays, 'links'))
            <div class="d-flex justify-content-center">
                {{ $deliveryTodays->links() }}
            </div>
        @endif 
    </div>
</div>