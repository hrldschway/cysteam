<div class="row">
    <div class="col-md-12">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Batch Delivery Details
                    </h3>
                </div>
                <div class="card-toolbar">
                    <a href="{{ route('batchDeliveries.edit', $batchDelivery->id) }}" class="btn btn-primary font-weight-bolder m-2">
                        <i class="icon-xl la la-pencil" text-success mr-5></i>
                    </a>
    
                    <button wire:click="confirm({{ $batchDelivery->id }})" class="btn btn-danger font-weight-bolder m-2 d-inline" type="submit">
                        <i class="icon-xl la la-trash"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-sm-12">
                            <table
                                class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                <tbody>
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Name</span>
                                        </td>
                                        <td>
                                            {{ $batchDelivery->name }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-12 mb-5">
        @foreach($deliveries as $delivery)
            @foreach($delivery->carts as $cart)
                <a wire:click="delivery({{ $cart->id }})" class="btn btn-secondary btn-success m-2">
                    #{{ $cart->reference_number }}
                </a>
            @endforeach
        @endforeach
    </div>

    <div class="col-md-12">
        @if ($cartItems)
            @include('batch_delivery.deliveries')
        @endif

        @include('batch_delivery.items_list')
    </div>
</div>

@push('scripts')
    <script>
        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete batch delivery!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.batchDeliveryId);
                }
            });
        });
    </script>
@endpush