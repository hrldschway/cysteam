<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Packages
            </h3>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('packages.create') }}" class="btn btn-primary font-weight-bolder">
                <i class="icon-xl la la-plus" text-success mr-5></i>Create Package
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="row justify-content-end">
            <div class="w-100">
                <div class="form-group">
                    <div class="input-group">
                        <input wire:model="searchQuery" type="text" class="form-control" placeholder="Search for..."/>

                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if($packages->isNotEmpty())
                        <!--begin: Datatable-->
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Transaction No</th>
                                    <th>Type</th>
                                    <th>Quantity</th>
                                    <th>Measurement</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($packages as $package)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $package->waybill->transaction_number }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $package->type }}
                                                    </span>
                                                    <span class="text-muted font-weight-bold">
                                                        #{{ $package->id }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $package->quantity }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $package->measurement }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-right">
                                            <div class="d-inline-flex">
                                                <a href="{{ route('packages.show', $package->id) }}"
                                                    class="btn btn-sm btn-clean btn-icon">
                                                    <i class="la la-eye"></i>
                                                </a>
    
                                                <a href="{{ route('packages.edit', $package->id) }}"
                                                    class="btn btn-sm btn-clean btn-icon">
                                                    <i class="la la-edit"></i>
                                                </a>
    
                                                <button wire:click="confirm({{ $package->id }})" class="btn btn-sm btn-clean btn-icon" type="submit">
                                                    <i class="la la-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                    @if(method_exists($packages, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $packages->links() }}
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
                confirmButtonText: "Yes, delete package!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.packageId);
                }
            });
        });
    </script>
@endpush