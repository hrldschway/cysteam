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
    </div>

    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Batch Deliveries
            </h3>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('batchDeliveries.create') }}" class="btn btn-primary font-weight-bolder mr-3">
                <i class="icon-xl la la-plus"></i>Create Batch Delivery
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    <!--begin: Datatable-->
                    <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th class="text-right"></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($batchDeliveries as $batchDelivery)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if((method_exists($batchDelivery, 'thumbnails') && $batchDelivery->thumbnails()->isNotEmpty()))
                                            <img src="{{ $batchDelivery->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" style="height: 50px">
                                        @else
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ strToUpper(substr($batchDelivery->name, 0, 3)) }}
                                                </div>
                                            </div>
                                        @endif
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $batchDelivery->name }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td class="text-right">
                                    <div class="d-inline-flex">
                                        <a href="{{ route('batchDeliveries.show', $batchDelivery->id) }}" class="btn btn-sm btn-clean btn-icon">
                                            <i class="la la-eye"></i>
                                        </a>
                                        <a href="{{ route('batchDeliveries.edit', $batchDelivery->id) }}" class="btn btn-sm btn-clean btn-icon">
                                            <i class="la la-edit"></i>
                                        </a>
                                        <button wire:click="confirm({{ $batchDelivery->id }})" class="btn btn-sm btn-clean btn-icon" type="submit">
                                            <i class="la la-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!--end: Datatable-->

                    @if(method_exists($batchDeliveries, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $batchDeliveries->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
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