<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <p class="text-md">{{ session('message') }}</p>
            </div>
        </div>
    @endif
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Cart Itemszxc
                </h3>
            </div>
            <div class="card-toolbar">
                <div wire:ignore class="d-flex flex-nowrap border border-muted rounded-md p-1 mr-3">
                    <div wire:ignore>
                        <div class="input-group d-flex flex-nowrap">
                            <select wire:model.lazy="sortField" id="sort-field" name="sort-field"
                                class="form-control searchable-select">
                                <option value="item">Item</option>
                                <option value="quantity">Quantity</option>
                                <option value="cost">Cost</option>
                                <option value="price_with_tax">Unit Price</option>
                                <option value="discount">Discount</option>
                                <option value="total_amount">Amount</option>
                                <option value="receipt_date">Receipt Date</option>
                            </select>
                        </div>
                    </div>
                    <div wire:ignore>
                        <div class="input-group d-flex flex-nowrap ml-2">
                            <select wire:model.lazy="sortOrder" id="sort-order" name="sort-order"
                                class="form-control searchable-select">
                                <option value="asc">Ascending</option>
                                <option value="desc">Descending</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex align-items-center text-muted font-weight-bold flex-nowrap mx-2">
                        <i class="fas fa-sort mr-1"></i>
                        Sort
                    </div>
                </div>
                <a href="{{ route('dashboard.exportCartItems', [
                        'start' => $startDate, 
                        'end' => $endDate, 
                        'selectedFilter' => $selectedFilter, 
                        'sortField' => $sortField, 
                        'sortOrder' => $sortOrder
                    ]) }}" 
                    class="btn btn-sm btn-primary" target="_blank">
                    <i class="la la-download"></i>
                    Export
                </a>
                <x-jet-dialog-modal wire:model="isModal">
                    <x-slot name="title">
                         Update Item Cost
                    </x-slot>
    
                    <x-slot name="content">
                        @include('livewire.dashboard.edit-cost')
                    </x-slot>
    
                </x-jet-dialog-modal>
            </div>
        </div>
    
        <div class="card-body">
            <div class="row d-flex">
                <div class="form-group col-xl-6 mb-0 pr-2 pl-0">
                    <div class="input-group">
                        <input wire:model="search" type="search" class="form-control" placeholder="Search for..." />
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end col-xl-6 pl-2 pr-0">
                    <div wire:ignore class="w-100">
                        <div class="input-group d-flex flex-nowrap">
                            <select
                            wire:model="selectedFilter" name="filter" id="filter"
                                class="form-control searchable-select">
                                <option value="All">All</option>
                                <option value="cost_greater_than_price">Cost is greater than price</option>
                                <option value="cost_equal_to_price">Cost is equal to price</option>
                                <option value="zero_cost">Zero Cost</option>
                                <option value="zero_price">Zero Price</option>
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">Filter
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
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
    
            <div wire:loading.remove>
                @if ($cartItems->isNotEmpty())
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Receipt No.</th>
                                    <th>Item</th>
                                    <th>Quantity</th>
                                    <th>Cost</th>
                                    <th>Unit Price</th>
                                    <th>Discount</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cartItems as $cartItem)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                <a href="{{ route('reports.receiptDetail', $cartItem->cart->id) }}" target="_blank">
                                                    {{ $cartItem->cart->reference_number }}
                                                </a>
                                            </span>
                                        </div>
                                    </td>

                                    <td class="@if ($sortField == 'item') bg-light-success @endif">
                                        <div class="d-flex align-items-center">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @if ($sortField == 'item')
                                                    <a href="{{ route('items.show', $cartItem->item_id) }}" class="text-success" target="_blank">
                                                        @if (isset($cartItem->item) && isset($cartItem->item->name_with_brand))
                                                            {{ $cartItem->item->name_with_brand }}
                                                        @endif
                                                    </a>
                                                @else 
                                                    <a href="{{ route('items.show', $cartItem->item_id) }}" target="_blank">
                                                        @if (isset($cartItem->item) && isset($cartItem->item->name_with_brand))
                                                            {{ $cartItem->item->name_with_brand }}
                                                        @endif
                                                    </a>
                                                @endif
                                            </span>
                                        </div>
                                    </td>
                                    
                                    <td class="@if ($sortField == 'quantity') bg-light-success text-success @endif">
                                        {{ formattedNumber($cartItem->quantity, 3) }}
                                    </td>
                                    
                                    <td class="@if ($sortField == 'cost') bg-light-success text-success @endif">
                                        @money($cartItem->cost, 'PHP')
                                    </td>
                                    
                                    <td class="@if ($sortField == 'price_with_tax') bg-light-success text-success @endif">
                                        @money($cartItem->price_with_tax, 'PHP')
                                    </td>
                                    
                                    <td class="@if ($sortField == 'discount') bg-light-success text-success @endif">
                                        @money($cartItem->discount, 'PHP')
                                    </td>
                                    
                                    <td class="@if ($sortField == 'total_amount') bg-light-success text-success @endif">
                                        @money($cartItem->total_amount, 'PHP')
                                    </td>
                                    
                                    <td class="@if ($sortField == 'receipt_date') bg-light-success text-success @endif">
                                        {{ Carbon\Carbon::parse($cartItem->receipt_date)->format('F j, Y') . ' ' . Carbon\Carbon::parse($cartItem->receipt_date)->format('h:i A') }}
                                    </td>

                                    <td class="text-right">
                                        <div class="d-inline-flex">
                                            <a wire:click="openEditModal({{ $cartItem->id }})" class="btn btn-sm btn-clean btn-icon" style="cursor:pointer">
                                                <i class="la la-edit"></i>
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
                                    <strong>"{{ $search }}"</strong>.</span>
                            @else
                                <span class="text-lg text-dark mt-5">There are currently no cart items.</span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#filter').on('change', function (e) {
            @this.set('selectedFilter', e.target.value);
        });
        $('#sort-field').on('change', function (e) {
            @this.set('sortField', e.target.value);
        });
        $('#sort-order').on('change', function (e) {
            @this.set('sortOrder', e.target.value);
        });
    </script>
@endpush