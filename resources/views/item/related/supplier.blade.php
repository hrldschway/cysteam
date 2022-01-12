<div class="card card-custom  mb-10 mt-5">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Suppliers
            </h3>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('items.itemSupplierCreate', $item->id) }}" 
                class="btn btn-primary float-right">
                <i class="icon-xl la la-plus"></i> Add Item Supplier
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if ($supplierItems->isNotEmpty())
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th class="text-center">Price</th>
                                    <th class="text-center">Discount</th>
                                    <th class="text-center">Discounted Price</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($supplierItems as $supplierItem)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">{{ strToUpper(substr($supplierItem->supplier->name, 0, 3)) }}</div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $supplierItem->supplier->name }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            @money($supplierItem->price ?? 0, 'PHP')
                                        </td>
                                        <td class="text-center">
                                            @foreach ( $supplierItem->supplierItemDiscounts as $supplierItemDiscount)
                                                <span>
                                                    {{ $supplierItemDiscount->discount }}
                                                    @if ($supplierItemDiscount->is_percentage == 1)
                                                        %
                                                    @endif      
                                                </span> <br>
                                            @endforeach
                                        </td>
    
                                        <td class="text-center">
                                            @money($supplierItem->discounted_price ?? 0, 'PHP')
                                        </td>
                                        <td>
                                            <div class="text-right">
                                                <a href="{{ route('suppliers.show', $supplierItem->supplier_id) }}"
                                                    class="btn btn-sm btn-clean btn-icon">
                                                    <i class="la la-eye"></i>
                                                </a>

                                                <form method="POST" class="d-inline" action="{{ route('items.deleteItemSupplier', [$item->id, $supplierItem->id]) }}">
                                                    @csrf

                                                    <input name="_method" type="hidden" value="DELETE">
                                                    <button type="submit" class="btn btn-sm btn-clean btn-icon delete_confirm" data-toggle="tooltip" title='Delete'><i class="la la-trash"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $supplierItems->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('.delete_confirm').click(function(event) {
            var form =  $(this).closest("form");
            var name = $(this).data("name");
            event.preventDefault();

            Swal.fire({
                title: "Are you sure?",
                text: "Delete item supplier!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Delete!",
                cancelButtonText: "Cancel!",
                reverseButtons: true
            }).then((willDelete) => {
                if (willDelete) {
                    form.submit();
                }
            });
        });
   </script>
@endpush