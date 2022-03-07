<div class="card card-custom mb-10 row">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Inventory Withdrawal Items
            </h3>
        </div>
        <div class="d-flex">
            <div class="d-flex align-items-center">
                <a href="{{ route('inventoryWithdrawals.export', $inventoryWithdrawal->id) }}" class="btn btn-primary font-weight-bolder mr-2">
                    <i class="icon-xl la la-receipt"></i> Export
                </a>
            </div>
            
            @if (!$inventoryWithdrawal->is_submitted)
            <div class="card-toolbar">
                <a href="{{ route('inventoryWithdrawalItems.create', $inventoryWithdrawal->id) }}" class="ml-3 btn btn-primary">
                    <i class="icon-xl la la-plus" text-success mr-5></i>Add Inventory Withdrawal Item
                </a>
            </div>
        @endif
        </div>
    </div>
    <div class="card-body">
        <div class="w-100">
            <form action="" method="GET">
                <div class="form-group">
                    <div class="input-group">
                        <input wire:model="search" type="text" class="form-control" name="search"
                            value="{{ request()->get('search') }}" placeholder="Search for..." />
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if ($inventoryWithdrawalItems->isNotEmpty())
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th width="40%">Item</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-center">Cost</th>
                                    <th class="text-center">Total Amount</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($inventoryWithdrawalItems as $inventoryWithdrawalItem)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">                                                
                                                @if((method_exists($inventoryWithdrawalItem->item, 'thumbnails') && $inventoryWithdrawalItem->item->thumbnails()->isNotEmpty()))
                                                <img src="{{ $inventoryWithdrawalItem->item->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" style="height: 50px">
                                                @else
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            @if($inventoryWithdrawalItem->item)
                                                                {{ strToUpper(substr($inventoryWithdrawalItem->item->name, 0, 3)) }}
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @if($inventoryWithdrawalItem->item)
                                                            <a href="{{ route('items.show', $inventoryWithdrawalItem->item->id) }}">
                                                                {{ $inventoryWithdrawalItem->item->name }}
                                                            </a>
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <div>                                                
                                                {{ $inventoryWithdrawalItem->quantity }}
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <div>
                                                @money($inventoryWithdrawalItem->item->purchase_price ?? 0, 'PHP')
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <div>
                                                @money($inventoryWithdrawalItem->quantity * $inventoryWithdrawalItem->item->price_with_tax ?? 0, 'PHP')
                                            </div>
                                        </td>

                                        <td class="text-right">
                                            <div class="d-inline-flex">
                                                @if (!$inventoryWithdrawal->is_submitted && !$inventoryWithdrawalItem->generalInventory)
                                                    <a href="{{ route('inventoryWithdrawalItems.edit', [$inventoryWithdrawal->id, $inventoryWithdrawalItem->id]) }}"
                                                        class="btn btn-sm btn-clean btn-icon" data-toggle="tooltip" title="Edit Inventory Withdrawal Item">
                                                        <i class="la la-edit"></i>
                                                    </a>

                                                    <form class="d-inline" action="{{ route('inventoryWithdrawalItems.destroy', [$inventoryWithdrawal->id, $inventoryWithdrawalItem->id])}}"
                                                        method="post">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-clean btn-icon" type="submit" data-toggle="tooltip" title='Delete Inventory Withdrawal Item'>
                                                            <i class="la la-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $inventoryWithdrawalItems->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
