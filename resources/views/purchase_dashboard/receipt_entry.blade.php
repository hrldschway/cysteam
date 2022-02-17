<div class="col-lg-6 col-xxl-4 order-1 order-xxl-2">
    <div class="card card-custom gutter-b pb-5">
        <div class="card-header border-0">
        <h3 class="card-title font-weight-bolder text-dark">List of In-progress Receipt Entry</h3>
        </div>
        <div class="mb-5">
            @foreach ($receiptEntries as $receiptEntry )
                <div class="d-flex align-items-center px-7 py-2">
                    <span class="bullet bullet-bar bg-success align-self-stretch mr-5"></span>
                    <div class="d-flex">
                        <a href="{{ route('receiptEntries.receiptEntry', $receiptEntry->id) }}" class="text-primary-75 text-hover-primary font-weight-bold font-size-lg">
                            {{ $receiptEntry->name }} 
                        </a>
                        <span class="text-muted">({{ $receiptEntry->purchase_order_no }})</span>
                    </div>
                </div>
            @endforeach 
        </div>
         @if(method_exists($receiptEntries, 'links'))
            <div class="d-flex justify-content-center">
                {{ $receiptEntries->links() }}
            </div>
        @endif
    </div>
</div>