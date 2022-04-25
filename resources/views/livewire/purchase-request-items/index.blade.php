<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Purchase Request Item
            </h3>
        </div>
        @if ($purchaseRequest->state == App\Enums\PurchaseRequestState::IN_PROGRESS() || $purchaseRequest->state == App\Enums\PurchaseRequestState::REJECTED())
            <div class="card-toolbar">
                <a href="{{ route('purchaseRequestItems.create', [$purchaseRequest->id]) }}" class="btn btn-primary">
                    <i class="icon-xl la la-plus" text-success mr-5></i> Add Item
                </a>
            </div>
        @endif
    </div>

    <div class="card-body">
        <div class="row justify-content-end">
            <div class="col-6">
                <div class="form-group">
                    <div class="input-group">
                        <input wire:model="search" type="text" class="form-control" name="search"
                            placeholder="Search for..." />
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div wire:ignore>
                    <div class="input-group w-100">
                        <select wire:model.lazy="selectedSupplier" name="name" id="selectedSupplier"
                            class="form-control searchable-select">
                            <option>All</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ ucwords(mb_strtolower($supplier->name)) }}
                                </option>
                            @endforeach
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Supplier<i class="la la-filter"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12 table-responsive">
                    @if ($purchaseRequestItems->isNotEmpty())
                        {{-- Purchase Request Items Table --}}
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Supplier</th>
                                    <th>Qty</th>
                                    <th class="text-center">UOM</th>
                                    <th class="text-center">Gross Price</th>
                                    <th class="text-center" title="Discounted Rate" style="width:200px">Disc Rate
                                    </th>
                                    <th class="text-center" title="Discounted Price">Price/Disc Price</th>
                                    <th class="text-center">Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($purchaseRequestItems as $purchaseRequestItem)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if (method_exists($purchaseRequestItem->item, 'thumbnails') && $purchaseRequestItem->item->thumbnails()->isNotEmpty())
                                                    <img src="{{ $purchaseRequestItem->item->thumbnails()->first()->thumbnail_url }}"
                                                        class="img-thumbnail text-center" style="height: 50px">
                                                @else
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($purchaseRequestItem->item->name, 0, 3)) }}
                                                        </div>
                                                    </div>
                                                @endif

                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        <a
                                                            href="{{ route('items.show', $purchaseRequestItem->item->id) }}">
                                                            {{ $purchaseRequestItem->item->name }}
                                                            {{ $purchaseRequestItem->item->brand ? '(' . $purchaseRequestItem->item->brand->name . ')' : '' }}
                                                        </a>
                                                    </span>
                                                    <span class="text-muted font-weight-bold">
                                                        #{{ $purchaseRequestItem->id }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @if ($purchaseRequestItem->supplier)
                                                            <a
                                                                href="{{ route('suppliers.show', $purchaseRequestItem->supplier->id) }}">
                                                                {{ $purchaseRequestItem->supplier->name }}
                                                            </a>
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            @foreach ($purchaseRequestItem->sizes as $size)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    {{ round($size->pivot->total, 3) }}
                                                </span>
                                            @endforeach

                                            @if ($purchaseRequestItem->piece_quantity)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    {{ $purchaseRequestItem->piece_quantity }}
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            @foreach ($purchaseRequestItem->sizes as $size)
                                                <a href="{{ route('sizes.show', $size->id) }}"
                                                    class="line-height-sm d-block font-size-lg pt-3 pb-3">
                                                    {{ $size->unit_of_measurement }}
                                                </a>
                                            @endforeach

                                            @if ($purchaseRequestItem->piece_quantity)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    {{ App\Enums\UnitOfMeasurement::PIECE() }}
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-right">
                                            @foreach ($purchaseRequestItem->sizes as $size)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    @money($purchaseRequestItem->price * $size->quantity ?? 0, 'PHP')
                                                </span>
                                            @endforeach

                                            @if ($purchaseRequestItem->piece_quantity)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    @money($purchaseRequestItem->price ?? 0, 'PHP')
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-right">
                                            @php
                                                $discountedPrice = $purchaseRequestItem->price;
                                                if (isset($purchaseRequestItem->supplierItem->supplierItemDiscounts)) {
                                                    foreach ($purchaseRequestItem->supplierItem->supplierItemDiscounts as $supplierItemDiscount) {
                                                        if ($supplierItemDiscount->discount > 0) {
                                                            if ($supplierItemDiscount->is_percentage) {
                                                                $discountedPrice = $discountedPrice - $discountedPrice * ($supplierItemDiscount->discount / 100);
                                                                echo "Less $supplierItemDiscount->discount% ($discountedPrice) <br>";
                                                            } else {
                                                                $discountedPrice = $discountedPrice - $supplierItemDiscount->discount;
                                                                echo "Less $supplierItemDiscount->discount ($discountedPrice) <br>";
                                                            }
                                                        }
                                                    }
                                                }
                                            @endphp
                                        </td>

                                        <td class="text-center">
                                            @foreach ($purchaseRequestItem->sizes as $size)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    @money($discountedPrice * $size->quantity ?? 0, 'PHP')
                                                </span>
                                            @endforeach

                                            @if ($purchaseRequestItem->piece_quantity)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    @money($discountedPrice * $purchaseRequestItem->piece_quantity ,
                                                    'PHP')
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            @foreach ($purchaseRequestItem->sizes as $size)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    @money($discountedPrice * $size->total_quantity ?? 0, 'PHP')
                                                </span>
                                            @endforeach

                                            @if ($purchaseRequestItem->piece_quantity)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    @money($discountedPrice * $purchaseRequestItem->piece_quantity ,
                                                    'PHP')
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-right">
                                            @if ($purchaseRequest->state != App\Enums\PurchaseRequestState::APPROVED())
                                                <div class="d-inline-flex">
                                                    <a href="{{ route('purchaseRequestItems.edit', [$purchaseRequest->id, $purchaseRequestItem->id]) }}"
                                                        class="btn btn-sm btn-clean btn-icon">
                                                        <i class="la la-edit"></i>
                                                    </a>

                                                    <form class="d-inline"
                                                        action="{{ route('purchaseRequestItems.destroy', [$purchaseRequest->id, $purchaseRequestItem->id]) }}"
                                                        method="post">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                                            <i class="la la-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{-- Purchase Request Items Table --}}
                    @endif

                    @if (method_exists($purchaseRequestItems, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $purchaseRequestItems->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#selectedSupplier').on('change', function(e) {
            @this.set('selectedSupplier', e.target.value);
        });
    </script>
@endpush
