<div class="card card-custom mb-10 mt-5">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <div class="input-group">
                <input wire:model="search" type="text" class="form-control" placeholder="Search for..."/>

                <div class="input-group-append">
                    <span class="input-group-text" type="submit">Search</span>
                </div>
            </div>
        </div>
        <div class="card-toolbar">
            <div wire:ignore>
                <div class="input-group">
                    <select wire:model="selectedStatus" name="status" id="status" class="form-control searchable-select">
                        <option value="all">All</option>
                        <option value="isDelivered">Delivered</option>
                        <option value="isPending">Pending</option>
                        <option value="isOverdue">Overdue</option>
                    </select>
                    <div class="input-group-append">
                        <span class="input-group-text" type="submit">Status<i class="la la-filter"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Deliveries
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('deliveries.create') }}" class="btn btn-primary font-weight-bolder">
                <i class="icon-xl la la-plus"></i>Create Delivery
            </a>
            <!--end::Button-->
        </div>
    </div>

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12 table-responsive">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Delivered By</th>
                                <th class="text-center">Contact No</th>
                                <th class="text-center">Amount</th>
                                <th class="text-center">Deliver Status</th>
                                <th class="text-right"></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($deliveries as $delivery)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($delivery->customer && (method_exists($delivery->customer, 'thumbnails') && $delivery->customer->thumbnails()->isNotEmpty()))
                                                <img src="{{ $delivery->customer->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" style="height: 50px">
                                            @else
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ strToUpper(substr($delivery->customer->company, 0, 3)) }}
                                                    </div>
                                                </div>
                                            @endif
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    <a href="{{ route('customers.show', $delivery->customer->id) }}">
                                                        {{ $delivery->customer->company }} - ({{ $delivery->customer->personnel_name }})
                                                    </a>
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        @if($delivery->deliverer)
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        <a href="{{ route('users.show', $delivery->deliverer->id) }}">
                                                            {{ $delivery->deliverer->name }}
                                                        </a>
                                                    </span>
                                                </div>
                                            </div>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            {{ $delivery->contact_number }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @money($delivery->amount ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        @if($delivery->is_delivered)
                                            <i class="la la-check text-success"></i>
                                        @else
                                            <i class="la la-remove text-danger"></i>
                                        @endif
                                    </td>

                                    <td class="text-right">
                                        <div class="d-inline-flex">
                                            <a href="{{ route('deliveries.show', $delivery->id) }}" class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>
                                            <a href="{{ route('deliveries.edit', $delivery->id) }}" class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-edit"></i>
                                            </a>
                                            <button wire:click="confirm({{ $delivery->id }})" class="btn btn-sm btn-clean btn-icon" type="submit">
                                                <i class="la la-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!--end: Datatable-->

                    @if(method_exists($deliveries, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $deliveries->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#status').on('change', function (e) {
            @this.set('selectedStatus', e.target.value);
        });
    </script>
    <script>
        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete delivery!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.deliveryId);
                    Swal.fire(
                        "Confirmed!",
                        "Delivery was deleted!",
                        "success"
                    );
                }
            });
        });
    </script>
@endpush