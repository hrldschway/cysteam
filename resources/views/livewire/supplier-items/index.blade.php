<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Supplier Item
                </h3>
            </div>
            <div class="card-toolbar">
                <a href="{{ route('supplierItems.create', $supplier->id) }}" class="btn btn-primary font-weight-bolder">
                    <i class="icon-xl la la-plus" text-success mr-5></i> New Record
                </a>
            </div>
        </div>
    
        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input wire:model="search" type="text" class="form-control" name="search" placeholder="Search for..." />
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
    
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        <!--begin: Datatable-->
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th class="text-left">Name</th>
                                    <th class="text-left">Price</th>
                                    <th class="text-left">Discount Rate</th>
                                    <th class="text-left">Remarks</th>
                                    <th></th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($supplierItems as $supplierItem)
                                <tr>
                                    <td class="text-left">
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ strToUpper(substr($supplierItem->item->name, 0, 3)) }}
                                                </div>
                                            </div>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $supplierItem->item->name }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="text-left">
                                        {{ $supplierItem->price }}
                                    </td>
    
                                    <td class="text-left">
                                        {{ $supplierItem->discount_rate }}
                                    </td>

                                    <td class="text-left">
                                        {{ $supplierItem->remarks }}
                                    </td>
    
                                    <td class="text-right">
                                        <div class="d-inline-flex">
                                            <a href="{{ route('supplierItems.show', [$supplier->id, $supplierItem->id]) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>
    
                                            <a href="{{ route('supplierItems.edit', [$supplier->id, $supplierItem->id]) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-edit"></i>
                                            </a>
    
                                            <button wire:click="confirm({{ $supplierItem->id }})"  class="btn btn-sm btn-clean btn-icon" type="submit">
                                                <i class="la la-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
    
                        @if(method_exists($supplierItems, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $supplierItems->links() }}
                        </div>
                        @endif
                    </div>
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
                confirmButtonText: "Yes, delete supplier item!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.supplierItemId);
                    Swal.fire(
                        "Confirmed!",
                        "Supplier item was deleted!",
                        "success"
                    );
                }
            });
        });
    </script>
@endpush