<div class="row">
    <div class="col-md-12">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Batch Delivery Details
                    </h3>
                </div>
                {{-- <div class="card-toolbar">
                    <div>
                        @if ($trucking->end_at <= Carbon\Carbon::today())
                            @if ($trucking->is_closed != 1)
                                <button wire:click="confirm({{ $trucking->id }})" type="submit" class="btn-primary form-control flex-fill">
                                    Generate Ending Inventory
                                </button>
                            @elseif($trucking->is_closed == 1)
                                <a href="{{ route('truckings.endingInventory', $trucking->id) }}" class="btn btn-primary font-weight-bolder m-2">
                                    View Ending Inventory
                                </a>
                            @endif
                        @endif
                    </div>
    
                    <a href="{{ route('truckings.edit', $trucking->id) }}" class="btn btn-primary font-weight-bolder m-2">
                        <i class="icon-xl la la-pencil" text-success mr-5></i>
                    </a>
    
                    <form class="d-inline" action="{{ route('truckings.destroy', $trucking->id)}}" method="post">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger font-weight-bolder m-2" type="submit">
                            <i class="icon-xl la la-trash"></i>
                        </button>
                    </form>
                </div> --}}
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
        @include('batch_delivery.deliveries')
        @include('batch_delivery.items_list')
    </div>
</div>

{{-- @push('scripts')
    <script>
        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, generate ending inventory!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    console.log(@this.generateEndingInventory(event.detail.truckingId));
                    Swal.fire(
                        "Confirmed!",
                        "You are now able to generate ending inventory.",
                        "success"
                    );
                } else if (result.dismiss === "cancel") {
                    Swal.fire(
                        "Cancelled",
                        "You are unable to generate ending inventory.",
                        "error"
                    );
                }
            });
        });
    </script>
@endpush --}}