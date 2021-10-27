<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Suppliers
            </h3>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
                <i class="icon-xl la la-plus" text-success mr-5></i> Create Supplier
            </a>
        </div>
    </div>

    <div class="card-body col-12">
        <div class="col-md-12 row d-flex justify-content-center">
            <div class="col-md-6">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div wire:ignore>
                    <div class="input-group">
                        <select wire:model="selectedStatus" name="status" id="status"
                            class="form-control searchable-select">
                            <option value="Principal">Principal</option>
                            <option value="All">All</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Principal
                                <i class="la la-filter"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12 table-responsive">
                    @if($suppliers->isNotEmpty())
                    <!--begin: Datatable-->
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Contacts</th>
                                <th>Mode Of Payment</th>
                                <th>Terms</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($suppliers as $supplier)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if((method_exists($supplier, 'thumbnails') && $supplier->thumbnails()->isNotEmpty()))
                                            <img src="{{ $supplier->thumbnails()->first()->thumbnail_url }}"
                                                    class="img-thumbnail text-center" style="height: 50px">
                                        @else
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ strToUpper(substr($supplier->name, 0, 3)) }}
                                                </div>
                                             </div>
                                       @endif

                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $supplier->name }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $supplier->email }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $supplier->contacts }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $supplier->mode_of_payment }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $supplier->terms }}
                                            </span>
                                        </div>
                                    </div>
                                </td>


                                <td class="text-right">
                                    <div class="d-inline-flex">
                                        <a href="{{ route('suppliers.show', $supplier->id) }}"
                                            class="btn btn-sm btn-clean btn-icon">
                                            <i class="la la-eye"></i>
                                        </a>

                                        <a href="{{ route('suppliers.edit', $supplier->id) }}"
                                            class="btn btn-sm btn-clean btn-icon">
                                            <i class="la la-edit"></i>
                                        </a>
                                        @if(auth()->user()->hasRole('Super Admin'))
                                            <button wire:click="confirm({{ $supplier->id }})" class="btn btn-sm btn-clean btn-icon" type="submit">
                                                <i class="la la-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif

                    @if(method_exists($suppliers, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $suppliers->links() }}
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

        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "Please be sure that there are no important transaction/s remaining!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete supplier!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.deleteSupplier(event.detail.supplierId);
                }
            });
        });
    </script>
@endpush