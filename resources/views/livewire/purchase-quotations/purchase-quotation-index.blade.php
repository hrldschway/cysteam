<div class="card card-custom mb-10 mt-5">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Purchase Quotations
            </h3>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('purchaseQuotations.create') }}" class="btn btn-primary" target="_blank" data-toggle="tooltip"
                title="Create Purchase Quotation">
                <i class="icon-xl la la-plus"></i> Create Purchase Quotation
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="form-group w-100">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control"
                        placeholder="Search purchase quotations" />
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">
                            Search
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    <table
                        class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Supplier</th>
                                <th class="text-center">Items Count</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($purchaseQuotations as $purchaseQuotation)
                                <tr class="po-row">
                                    <td>
                                        @if ($purchaseQuotation->supplier)
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    <a
                                                        href="{{ route('suppliers.show', $purchaseQuotation->supplier->id) }}">
                                                        {{ $purchaseQuotation->supplier->name }}
                                                    </a>
                                                </span>
                                            </div>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $purchaseQuotation->purchase_quotation_items_count }}
                                            </span>
                                        </div>
                                    </td>

                                    <td class="text-right">
                                        <div class="d-inline-flex">
                                            <a href="{{ route('purchaseQuotations.show', $purchaseQuotation->id) }}"
                                                data-toggle="tooltip" title="View Purchase Quotation"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>

                                            <a href="{{ route('purchaseQuotations.edit', $purchaseQuotation->id) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-edit"></i>
                                            </a>

                                            <button
                                                wire:click="confirmDeletePurchaseQuotation({{ $purchaseQuotation->id }})"
                                                class="btn btn-sm btn-clean btn-icon" type="submit">
                                                <i class="la la-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!--end: Datatable-->

                    @if (method_exists($purchaseQuotations, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $purchaseQuotations->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
