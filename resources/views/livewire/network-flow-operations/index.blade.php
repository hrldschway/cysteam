<div>
    <div wire:ignore class="col-md-6 pl-0">
        <div class="input-group d-flex flex-nowrap gutter-b">
            <select wire:model="selectedCart" name="filter" id="cart-select"
                class="form-control bg-transparent">
            </select>

            <div class="input-group-append">
                <span class="input-group-text" type="submit">Search
                    <i class="la la-filter"></i>
                </span>
            </div>
        </div>
    </div>
    <div wire:loading class="col-md-12 mt-8">
        <div class="w-100 d-flex justify-content-center align-items-center">
            <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
            <span class="text-dark-75 text-xl">Loading...</span>
        </div>
    </div>
    <div wire:loading.remove>
        @if($cart)
            <div class="col-md-12 d-flex px-0">
                <div class="col-md-6 pl-0">
                    <div class="card card-custom card-stretched gutter-b">
                        <div class="card-body">
                            <div class="d-flex mb-5">
                                <span class="text-lg-text-dark-75 font-weight-bolder">
                                    Network Flow Operations
                                </span>
                            </div>
                            <div class="example example-basic">
                                <div class="example-preview">
                                    <!--begin::Timeline-->
                                    <div class="timeline timeline-3">
                                        <div class="timeline-items">
                                            @foreach($networkFlowOperations as $networkFlowOperation)
                                                @switch($networkFlowOperation->type)
                                                    @case(App\Enums\NetworkFlowOperationType::BOOKING)
                                                        @include('livewire.network-flow-operations.network-flow-types.1-booking')
                                                        @break
                                                    @case(App\Enums\NetworkFlowOperationType::CART)
                                                        @include('livewire.network-flow-operations.network-flow-types.2-cart')
                                                        @break
                                                    @case(App\Enums\NetworkFlowOperationType::DUE_DATE)
                                                        @if($cart->payment_type == App\Enums\CartPaymentType::CREDIT)
                                                            @include('livewire.network-flow-operations.network-flow-types.3-due-date')
                                                        @endif
                                                        @break
                                                    @case(App\Enums\NetworkFlowOperationType::DELIVERY_SCHEDULE)
                                                        @include('livewire.network-flow-operations.network-flow-types.4-delivery-schedule')
                                                        @break
                                                    @case(App\Enums\NetworkFlowOperationType::WAREHOUSE)
                                                        @include('livewire.network-flow-operations.network-flow-types.5-warehouse')
                                                        @break
                                                    @case(App\Enums\NetworkFlowOperationType::PICKUP)
                                                        @include('livewire.network-flow-operations.network-flow-types.6-pick-up')
                                                        @break
                                                    @case(App\Enums\NetworkFlowOperationType::DELIVERED)
                                                        @include('livewire.network-flow-operations.network-flow-types.7-delivered')
                                                        @break
                                                    @case(App\Enums\NetworkFlowOperationType::BAD_ORDER)
                                                        @include('livewire.network-flow-operations.network-flow-types.8-bad-order')
                                                        @break
                                                    @case(App\Enums\NetworkFlowOperationType::SALES_RETURN)
                                                        @include('livewire.network-flow-operations.network-flow-types.9-sales-return')
                                                        @break
                                                    @case(App\Enums\NetworkFlowOperationType::COUNTERING)
                                                        @if($cart->payment_type == App\Enums\CartPaymentType::CREDIT)
                                                            @include('livewire.network-flow-operations.network-flow-types.10-countering')
                                                        @endif
                                                        @break
                                                    @case(App\Enums\NetworkFlowOperationType::COLLECTION)
                                                        @if($cart->payment_type == App\Enums\CartPaymentType::CREDIT)
                                                            @include('livewire.network-flow-operations.network-flow-types.11-collection')
                                                        @endif
                                                        @break
                                                    @case(App\Enums\NetworkFlowOperationType::REMITTANCE)
                                                        @include('livewire.network-flow-operations.network-flow-types.12-remittance')
                                                        @break
                                                    @case(App\Enums\NetworkFlowOperationType::BANK_DEPOSIT)
                                                        @include('livewire.network-flow-operations.network-flow-types.13-bank-deposit')
                                                        @break
                                                @endswitch
                                            @endforeach
                                        </div>
                                    </div>
                                    <!--end::Timeline-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 pr-0">
                    @livewire('comments.index', ['modelId' => 1, 'modelType' => App\Models\NetworkFLowOperation::class])
                </div>
            </div>
        @endif
    </div>
</div>

<script>
    $(document).ready(function() {
        renderCartsSelect();
        
        function renderCartsSelect() {
            $('#cart-select').select2({
                placeholder: 'Search receipt.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('networkFlowOperations.selectCarts') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1,
                        }

                        return query;
                    },
                    processResults: function (data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            $('#cart-select').on('change', function(e) {
                @this.set('selectedCart', e.target.value);
            });
        }
    });
</script>