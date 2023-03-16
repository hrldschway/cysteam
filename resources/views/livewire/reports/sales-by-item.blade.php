<div>
    <div class="row">
        {{-- Items --}}
        <div class="col-xl-3">
            <div class="card card-custom  gutter-b">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">
                                {{ number_format(floatval($totalCartItems->items)) }}
                            </div>
                            <div class="text-black-50 font-size-lg font-weight-bold">
                                @if ($totalCartItems->items > 1)
                                    Items
                                @else
                                    Item
                                @endif
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fa fa-box text-primary icon-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Items --}}

        {{-- Quantity --}}
        <div class="col-xl-3">
            <div class="card card-custom  gutter-b">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">
                                {{ floatval(number_format($totalCartItems->quantity, 3)) }}
                            </div>
                            <div class="text-black-50 font-size-lg font-weight-bold">
                                Quantity
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fa fa-balance-scale text-info icon-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Quantity --}}
        {{-- Cost of Sales --}}
        <div class="col-xl-3">
            <div class="card card-custom  gutter-b">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">
                                @money($totalCartItems->cost_of_sales ?? 0, 'PHP')
                            </div>
                            <div class="text-black-50 font-size-lg font-weight-bold">
                                Cost of Sales
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fa fa-coins text-warning icon-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Cost of Sales --}}

        {{-- Gross Profit --}}
        <div class="col-xl-3">
            <div class="card card-custom  gutter-b">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">
                                @money($totalCartItems->gross_profit ?? 0, 'PHP')
                            </div>
                            <div class="text-black-50 font-size-lg font-weight-bold">
                                Gross Profit
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fa fa-money-bill-alt text-success icon-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Gross Profit --}}
    </div>

    @include('reports.charts.sales_chart')

    <div class="d-flex justify-content-end">
        <a class="btn btn-sm btn-primary m-2 float-right"
            href="{{ route('reports.exportSalesByItem', ['filter' => $filter,'start' => $startDate,'end' => $endDate,'selectedSalesperson' => $selectedSalesperson]) }}">
            <i class="icon-lg la la-download"></i> Export
        </a>
    </div>

    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Sales by Item
                </h3>
            </div>
            <div class="card-toolbar">
                <div wire:ignore>
                    <div class="input-group w-100">
                        <select wire:model="selectedSalesperson" name="selectedSalesperson" id="selectedSalesperson"
                            class="form-control searchable-select">
                            <option value="All">All</option>
                            @foreach ($salespersons as $salesperson)
                                <option value="{{ $salesperson->id }}">{{ $salesperson->user->name }}</option>
                            @endforeach
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Salesperson<i
                                    class="la la-filter"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="row justify-content-end">
                <div class="flex-wrap w-100">
                    <div class="input-group">
                        <input wire:model="search" type="search" class="form-control" placeholder="Search for..." />

                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Search</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        @if ($cartItems->isNotEmpty())
                            <!--begin: Datatable-->
                            <table
                                class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline"
                                id="kt_datatable">
                                <thead>
                                    <tr>
                                        <th style="width: 25%;">Item</th>
                                        <th>Quantity</th>
                                        <th>Item Price</th>
                                        <th>Item Cost</th>
                                        <th>Total Sales</th>
                                        <th>Cost of Sale</th>
                                        <th>Discount</th>
                                        <th>Gross Profit</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($cartItems as $cartItem)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if ($cartItem->item->thumbnails()->isNotEmpty())
                                                        <img src="{{ $cartItem->item->thumbnails()->first()->thumbnail_url }}"
                                                            class="img-thumbnail text-center" style="height: 60px"
                                                            alt="{{ $cartItem->item->name }} image.">
                                                    @else
                                                        <div class="symbol symbol-60 symbol-light-success">
                                                            <div class="symbol-label font-size-h5">
                                                                {{ strToUpper(substr($cartItem->item->name, 0, 3)) }}
                                                            </div>
                                                        </div>
                                                    @endif

                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-md d-block pb-2">
                                                            <a
                                                                href="{{ route('items.show', $cartItem->item->id) }}">{{ $cartItem->item->name }}</a>
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $cartItem->quantity }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @money($cartItem->item->vatable_price ?? 0, 'PHP')
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @money($cartItem->cost ?? 0, 'PHP')
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @money(applyTax($cartItem->price, true)
                                                            * $cartItem->quantity ?? 0, 'PHP')
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @money($cartItem->cost_of_sales ?? 0, 'PHP')
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @money($cartItem->item_discount ?? 0, 'PHP')
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @money($cartItem->gross_profit ?? 0, 'PHP')
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                <div class="d-inline-flex">
                                                    <a href="{{ route('reports.salesByItemDetails', ['item' => $cartItem->item->id,'filter' => request()->filter,'start' => request()->start,'end' => request()->end]) }}"
                                                        class="btn btn-sm btn-clean btn-icon" data-toggle="tooltip" title="Show Sales Item Details">
                                                        <i class="la la-eye"></i>
                                                    </a>
                                                    <a href="{{ route('items.exportCustomerPurchases', ['item' => $cartItem->item->id,'filter' => request()->filter,'start' => request()->start,'end' => request()->end]) }}"
                                                        class="btn btn-sm btn-clean btn-icon" data-toggle="tooltip" title="Export Customer Purchases">
                                                        <i class="la la-file-excel"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-center">
                                {{ $cartItems->links() }}
                            </div>
                        @else
                            <div class="w-100 d-flex justify-content-center">
                                <div class="d-flex flex-col align-items-center">
                                    <span class="svg-icon svg-icon-primary svg-icon-8x">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                            viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path
                                                    d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z"
                                                    fill="#000000" opacity="0.3" />
                                                <path
                                                    d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z"
                                                    fill="#000000" />
                                            </g>
                                        </svg>
                                    </span>
                                    @if ($search)
                                        <span class="text-lg text-dark mt-5">There are no results found for
                                            "{{ $search }}".</span>
                                    @else
                                        <span class="text-lg text-dark mt-5">There are currently no sales by item.</span>
                                    @endif
                                </div>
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
        $('#selectedSalesperson').on('change', function(e) {
            @this.set('selectedSalesperson', e.target.value);
        });
    </script>
@endpush
