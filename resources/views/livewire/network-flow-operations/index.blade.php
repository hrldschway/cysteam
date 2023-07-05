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
                                                @case('Booking')
                                                    @include('livewire.network-flow-operations.network-flow-types.1-booking')
                                                    @break
                                                @case('Cart')
                                                    @include('livewire.network-flow-operations.network-flow-types.2-cart')
                                                    @break
                                                @case('Delivery Schedule')
                                                    @include('livewire.network-flow-operations.network-flow-types.3-delivery-schedule')
                                                    @break
                                                @case('Warehouse')
                                                    @include('livewire.network-flow-operations.network-flow-types.4-warehouse')
                                                    @break
                                                @case('Pick Up')
                                                    @include('livewire.network-flow-operations.network-flow-types.5-pick-up')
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