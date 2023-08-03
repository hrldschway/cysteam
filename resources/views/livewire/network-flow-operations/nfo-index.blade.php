<div>
    <div class="col-md-12 px-0 d-flex align-items-center">
        <div wire:ignore class="col-md-6 pl-0">
            <div class="input-group d-flex flex-nowrap gutter-b">
                <select wire:model="selectedCartId" name="filter" id="cart-select" class="form-control">
                </select>
                <div class="input-group-append">
                    <span class="input-group-text">
                        Search
                        <i class="la la-search"></i>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-md-6 text-center pr-0">
            <span wire:loading.remove wire:target="selectNfoId" class="text-lg font-weight-bolder text-dark-75">
                {{ $selectedNFOType }}
            </span>
        </div>
    </div>

    <div wire:loading wire:target="setSelectedCartId" class="col-md-12 mt-8">
        <div class="w-100 d-flex justify-content-center align-items-center">
            <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status"
                aria-hidden="true"></span>
            <span class="text-dark-75 text-xl">
                Loading...
            </span>
        </div>
    </div>

    <div wire:loading.remove wire:target="setSelectedCartId">
        <div class="col-md-12 d-flex px-0">
            @if ($cart)
                <div class="col-md-6 pl-0">
                    <div class="card card-custom card-stretched gutter-b">
                        <div class="card-body">
                            <div class="d-flex flex-col mb-5">
                                <div class="d-flex justify-content-between mb-3">
                                    <span class="text-lg text-dark-75 font-weight-bolder">
                                        Network Flow Operations
                                    </span>
                                    <i wire:click="closeNFO" wire:loading.remove wire:target="closeNFO" class="la la-close text-danger cursor-pointer"
                                        data-title="Close network flow operation" data-toggle="tooltip"></i>
                                    <span wire:loading wire:target="closeNFO" class="spinner spinner-track spinner-muted spinner-md mr-6" role="status"
                                        aria-hidden="true"></span>
                                </div>
                                @if($cart->customer)
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 mr-3">
                                            @if($cart->customer->file)
                                                <div class="d-flex flex-col">
                                                    <a href="{{ $cart->customer->file->url }}" class="symbol symbol-40" target="_blank">
                                                        <img src="{{ $cart->customer->file->url }}" alt="image" style="
                                                            max-height: 40px;
                                                            min-height: 40px;
                                                            max-width: 40px;
                                                            min-width: 40px;
                                                            object-fit: cover;">
                                                    </a>
                                                </div>
                                            @else
                                                <div class="symbol symbol-40 symbol-light-primary">
                                                    <span class="text-lg symbol-label font-weight-boldest">{{ getNameInitials($cart->customer->name) }}</span>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="d-flex flex-col line-height-md">
                                            <a href="{{ route('customers.show', $cart->customer->id) }}" 
                                                class="d-flex flex-col line-height-md" target="_blank">
                                                <span class="font-weight-bolder">
                                                    {{ $cart->customer->name }}
                                                </span>
                                                <span class="text-muted text-sm">
                                                    {{ $cart->customer->company ?? '' }}
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="timeline timeline-3">
                                <div class="timeline-items">
                                    @foreach ($networkFlowOperations as $networkFlowOperation)
                                        @switch($networkFlowOperation->type)
                                            @case(App\Enums\NetworkFlowOperationType::BOOKING)
                                                @include('livewire.network-flow-operations.network-flow-types.1-booking')
                                            @break

                                            @case(App\Enums\NetworkFlowOperationType::CART)
                                                @include('livewire.network-flow-operations.network-flow-types.2-cart')
                                            @break

                                            @case(App\Enums\NetworkFlowOperationType::DUE_DATE)
                                                @if ($cart->payment_type == App\Enums\CartPaymentType::CREDIT)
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
                                                @if ($cart->payment_type == App\Enums\CartPaymentType::CREDIT)
                                                    @include('livewire.network-flow-operations.network-flow-types.10-countering')
                                                @endif
                                            @break

                                            @case(App\Enums\NetworkFlowOperationType::COLLECTION)
                                                @if ($cart->payment_type == App\Enums\CartPaymentType::CREDIT)
                                                    @include('livewire.network-flow-operations.network-flow-types.11-collection')
                                                @endif
                                            @break

                                            @case(App\Enums\NetworkFlowOperationType::REMITTANCE)
                                                @include('livewire.network-flow-operations.network-flow-types.12-remittance')
                                            @break

                                            @case(App\Enums\NetworkFlowOperationType::BANK_DEPOSIT)
                                                @include('livewire.network-flow-operations.network-flow-types.13-bank-deposit')
                                            @break

                                            @case(App\Enums\NetworkFlowOperationType::MATCH_POINT_VERIFICATION)
                                                @include('livewire.network-flow-operations.network-flow-types.14-verification')
                                            @break
                                        @endswitch
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <div class="col-md-6 d-flex flex-col pr-0">
                <span wire:loading wire:target="selectNfoId" class="text-center text-danger mt-10">
                    <div class="d-flex flex-col justify-content-center align-items-center">
                        <span class="spinner spinner-track spinner-primary spinner-md mr-5" role="status"
                        aria-hidden="true"></span>
                        <span class="text-dark-75 mt-5">Loading comment section...</span>
                    </div>
                </span>
                <div wire:loading.remove wire:target="selectNfoId">
                    @if ($selectedNFOId)
                        @switch($selectedNFOType)
                            @case(App\Enums\NetworkFlowOperationType::BOOKING)
                                @livewire('comments.index', ['modelId' => $selectedNFOId, 'modelType' => App\Models\NetworkFLowOperation::class])
                            @break

                            @case(App\Enums\NetworkFlowOperationType::CART)
                                @livewire('comments.index', ['modelId' => $selectedNFOId, 'modelType' => App\Models\NetworkFLowOperation::class])
                            @break

                            @case(App\Enums\NetworkFlowOperationType::DUE_DATE)
                                @livewire('comments.index', ['modelId' => $selectedNFOId, 'modelType' => App\Models\NetworkFLowOperation::class])
                            @break

                            @case(App\Enums\NetworkFlowOperationType::DELIVERY_SCHEDULE)
                                @livewire('comments.index', ['modelId' => $selectedNFOId, 'modelType' => App\Models\NetworkFLowOperation::class])
                            @break

                            @case(App\Enums\NetworkFlowOperationType::WAREHOUSE)
                                @livewire('comments.index', ['modelId' => $selectedNFOId, 'modelType' => App\Models\NetworkFLowOperation::class])
                            @break

                            @case(App\Enums\NetworkFlowOperationType::PICKUP)
                                @livewire('comments.index', ['modelId' => $selectedNFOId, 'modelType' => App\Models\NetworkFLowOperation::class])
                            @break

                            @case(App\Enums\NetworkFlowOperationType::DELIVERED)
                                @livewire('comments.index', ['modelId' => $selectedNFOId, 'modelType' => App\Models\NetworkFLowOperation::class])
                            @break

                            @case(App\Enums\NetworkFlowOperationType::BAD_ORDER)
                                @livewire('comments.index', ['modelId' => $selectedNFOId, 'modelType' => App\Models\NetworkFLowOperation::class])
                            @break

                            @case(App\Enums\NetworkFlowOperationType::SALES_RETURN)
                                @livewire('comments.index', ['modelId' => $selectedNFOId, 'modelType' => App\Models\NetworkFLowOperation::class])
                            @break

                            @case(App\Enums\NetworkFlowOperationType::COUNTERING)
                                @livewire('comments.index', ['modelId' => $selectedNFOId, 'modelType' => App\Models\NetworkFLowOperation::class])
                            @break

                            @case(App\Enums\NetworkFlowOperationType::COLLECTION)
                                @livewire('comments.index', ['modelId' => $selectedNFOId, 'modelType' => App\Models\NetworkFLowOperation::class])
                            @break

                            @case(App\Enums\NetworkFlowOperationType::REMITTANCE)
                                @livewire('comments.index', ['modelId' => $selectedNFOId, 'modelType' => App\Models\NetworkFLowOperation::class])
                            @break

                            @case(App\Enums\NetworkFlowOperationType::BANK_DEPOSIT)
                                @livewire('comments.index', ['modelId' => $selectedNFOId, 'modelType' => App\Models\NetworkFLowOperation::class])
                            @break

                            @case(App\Enums\NetworkFlowOperationType::MATCH_POINT_VERIFICATION)
                                @livewire('comments.index', ['modelId' => $selectedNFOId, 'modelType' => App\Models\NetworkFLowOperation::class])
                            @break
                        @endswitch
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderCartsSelect();

            window.addEventListener('reset-cart', event => {
                $('#cart-select').val(null).trigger('change');
                console.log('event', event);
            })
        });

        function renderCartsSelect() {
            $('#cart-select').select2({
                placeholder: 'Search receipt.',
                width: "100%",
                ajax: {
                    url: "{{ route('networkFlowOperations.selectCarts') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1,
                        }

                        return query;
                    },
                    processResults: function(data) {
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
                @this.setSelectedCartId(e.target.value);
            });

            if (@this.selectedCartId) {
                const selected = $("<option selected='selected'></option>")
                    .val(@this.selectedCartId)
                    .text(@this.selectedCartText);
                $("#cart-select").append(selected).trigger('change');
            }
        }
    </script>
@endpush
