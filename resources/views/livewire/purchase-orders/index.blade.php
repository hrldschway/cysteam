<div class="card card-custom mb-10 mt-5">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Purchase Order
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="row justify-content-end">
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <input wire:model="searchQuery" type="text" class="form-control" placeholder="Search for..." />
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div wire:ignore>
                    <div class="input-group">
                        <select wire:model="selectedState" name="state" id="state" class="form-control searchable-select" style="width: 72%">
                            <option value="all">All</option>
                            @foreach($purchaseOrderStates as $purchaseOrderState)
                                <option value="{{ $purchaseOrderState }}">{{ $purchaseOrderState }}</option>
                            @endforeach
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Status<i class="la la-filter"></i></span>
                        </div>
                    </div>
                </div>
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
                                <th style="width: 50px">ID</th>
                                <th>Name</th>
                                <th>Supplier</th>
                                <th>Purchase Order No.</th>
                                <th>Sales Discount</th>
                                <th>Total Amount</th>
                                <th>Terms</th>
                                <th>State</th>
                                <th style="width: 13%;"></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($purchaseOrders as $purchaseOrder)
                            <tr class="po-row">
                                <td>{{ $purchaseOrder->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-50 symbol-light-success">
                                            <div class="symbol-label font-size-h5">
                                                {{ strToUpper(substr($purchaseOrder->name, 0, 3)) }}
                                            </div>
                                        </div>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $purchaseOrder->name }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if ($purchaseOrder->supplier)
                                    <div class="ml-3">
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            <a href="{{ route('suppliers.show', $purchaseOrder->supplier->id) }}">
                                                {{ $purchaseOrder->supplier->name }}
                                            </a>
                                        </span>
                                    </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $purchaseOrder->purchase_order_no }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if (!$purchaseOrder->is_discounts_applied)
                                        <input type="hidden" class="purchase-order-id" value="{{ $purchaseOrder->id }}">
                                        <button class="btn btn-primary btn-sm btn-apply-discount">Apply sales discount</button>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2 total-sales">
                                                @money($purchaseOrder->total_amount ?? 0, 'PHP')
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $purchaseOrder->terms }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">

                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $purchaseOrder->state }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('purchaseOrders.show', $purchaseOrder->id) }}"
                                        class="btn btn-sm btn-clean btn-icon">
                                        <i class="la la-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!--end: Datatable-->

                    @if(method_exists($purchaseOrders, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $purchaseOrders->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#state').on('change', function (e) {
            @this.set('selectedState', e.target.value);
        });

        $(document).on('click', '.btn-apply-discount', function(){
            var _this = $(this);
            $.ajax({
                url: 'purchase-orders/' + _this.parents('.po-row').find('.purchase-order-id').val() + '/apply-sales-discount',
                type: 'POST',
                data: [],

                beforeSend: function(){
                    _this.text('processing...');
                    _this.prop('disabled', true);
                },
                success:function(data) {
                    if (data.status == "success") {
                        _this.parents('.po-row').find('.total-sales').text(data.totalSales);
                        Swal.fire(
                            "Discount",
                            "You have a total of " + data.totalDiscount + " discount!",
                            "success");
                        
                        _this.hide();
                    }else{
                        Swal.fire(
                            "Error!",
                            "Something went wrong. Please try again or contact your system administrator.",
                            "danger");
                        _this.text('Apply sales discount');
                    }
                    
                },
                complete:function(){
                    _this.prop('disabled', false);
                },
                error: function (error) {
                    Swal.fire(
                            "Error!",
                            "Something went wrong. Please contact your system administrator.",
                            "danger");
                },
            });

        });
    </script>
@endpush