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
                    Cart Items
                </h3>
            </div>
            <div class="card-toolbar">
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
                <div class="form-group col-xl-6">
                    <div class="input-group">
                        <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />
                        <div class="input-group-append">
                            <input type="hidden" name="filter" value="{{ request()->filter }}">
                                <input type="hidden" name="start" value="{{ request()->start }}">
                                <input type="hidden" name="end" value="{{ request()->end }}">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
                <div class="card-toolbar d-flex justify-content-end col-xl-6">
                    <div class="col-md-12">
                        <div wire:ignore>
                            <div class="input-group">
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
            </div>
    
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($cartItems->isNotEmpty())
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
                                        <th>Salesman</th>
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
                                                    <a href="{{ route('reports.receiptDetail', $cartItem->cart->id) }}">
                                                        {{ $cartItem->cart->reference_number }}
                                                    </a>
                                                </span>
                                            </div>
                                        </td>
    
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @if (isset($cartItem->item) && isset($cartItem->item->name_with_brand))
                                                    {{ $cartItem->item->name_with_brand }}
                                                    @endif
                                                </span>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $cartItem->quantity }}
                                                </span>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @money($cartItem->cost ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @money($cartItem->price_with_tax ?? 0 , 'PHP')
                                                </span>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @money($cartItem->discount ?? 0 , 'PHP')
                                                </span>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @money($cartItem->total_amount ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @if ($cartItem->cart->salesman)
                                                        <a href="{{ route('users.show', $cartItem->cart->salesman->id) }}">
                                                            {{ $cartItem->cart->salesman->name }}
                                                        </a>
                                                    @endif
                                                </span>
                                            </div>
                                        </td>
    
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ Carbon\Carbon::parse($cartItem->receipt_date)->format('F j, Y') . ' ' . Carbon\Carbon::parse($cartItem->created_at)->format('h:i A') }}
                                                </span>
                                            </div>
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
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#filter').on('change', function (e) {
            @this.set('selectedFilter', e.target.value);
        });
    </script>
@endpush