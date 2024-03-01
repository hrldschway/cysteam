<div class="card card-custom mb-10">
    <div class="card-header flex-wrap w-100 d-flex justify-content-between">
        <div class="card-title d-flex align-items-center">
            <h3 class="card-label">
                Inventory Valuations
            </h3>
        </div>
        <div class="card-toolbar">
            <div wire:ignore class="mr-3">
                <div class="input-group d-flex justify-content-end">
                    <select wire:model="sort" name="sort" id="sort" class="form-control searchable-select">
                        <option value="All">All</option>
                        <option value="desc">Highest to Lowest</option>
                        <option value="asc">Lowest to Highest</option>
                    </select>
                    <div class="input-group-append">
                        <span class="input-group-text" type="submit"><i class="la la-filter"></i>
                            Sort By
                        </span>
                    </div>
                </div>
            </div>
            <div wire:ignore>
                <div class="input-group d-flex justify-content-end">
                    <select wire:model="marginStatus" name="marginStatus" id="marginStatus"
                        class="form-control searchable-select">
                        <option value="all">All</option>
                        <option value="zero">Zero Margin</option>
                        <option value="positive">Positive Margin</option>
                        <option value="negative">Negative Margin</option>
                    </select>
                    <div class="input-group-append">
                        <span class="input-group-text" type="submit">
                            <i class="la la-filter"></i>
                            Filter
                        </span>
                    </div>
                </div>
            </div>
            <a href="{{ route('inventories.valuationStatistics') }}" class="btn btn-sm btn-primary ml-3">
                View Statistics
            </a>
        </div>
    </div>
    <div class="card-body pt-5">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="w-100 d-flex align-items-center">
                    <div class="form-group mb-0" style="width: 100%">
                        <div class="input-group">
                            <input wire:model="search" type="search" class="form-control" name="search" placeholder="Search for..."/>
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div wire:loading class="col-md-12 mt-8">
                    <div class="w-100 d-flex justify-content-center align-items-center">
                        <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                        <span class="text-dark-75 text-xl">Loading...</span>
                    </div>
                </div>
                <div wire:loading.remove class="col-md-12">
                    @if ($items->isNotEmpty())
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>In Stock</th>
                                    <th>Average Cost</th>
                                    <th>Selling Price</th>
                                    <th>Inventory Value</th>
                                    <th>Retail Value</th>
                                    <th>Potential Profit</th>
                                    <th>Margin</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($items as $item)
                                    <tr @if ($item->margin <= 0) class="table-danger" @endif>
                                        <td>
                                            <a href="{{ route('items.show', $item->id) }}">
                                                {{ $item->name }}
                                            </a>
                                        </td>

                                        <td>
                                            {{ formattedNumber($item->in_stock, 3) }}
                                        </td>

                                        <td>
                                            @money($item->purchase_price, 'PHP')
                                        </td>

                                        <td>
                                            @money(($item->price_with_tax), 'PHP')
                                        </td>

                                        <td>
                                            @money($item->inventory_value, 'PHP')
                                        </td>

                                        <td>
                                            @money($item->retail_value, 'PHP')
                                        </td>

                                        <td>
                                            @money($item->potential_profit, 'PHP')
                                        </td>

                                        <td>
                                            {{ number_format($item->margin, 2) }}%
                                        </td>

                                        <td>
                                            <a href="{{ route('inventories.valuationDetails', $item->id) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if(method_exists($items, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $items->links() }}
                            </div>
                        @endif
                    @else
                        <div class="w-100 d-flex justify-content-center">
                            <div class="d-flex flex-col align-items-center">
                                <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24"/>
                                        <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                        <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                                    </g>
                                </svg><!--end::Svg Icon--></span>
                                @if ($search)
                                    <span class="text-lg text-dark mt-5">There are no results for <strong>"{{ $search }}"</strong>.</span>
                                @else
                                    <span class="text-lg text-dark mt-5">There are currently no inventory valuations.</span>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        $('#marginStatus').on('change', function(e) {
            @this.set('marginStatus', e.target.value);
        });

        $('#sort').on('change', function(e) {
            @this.set('sort', e.target.value);
        });
    </script>
@endpush
