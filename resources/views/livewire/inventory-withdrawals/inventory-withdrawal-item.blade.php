<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="text-md">{{ session('message') }}</span>
            </div>
        </div>
    @endif 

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
                        <x-jet-button wire:click="openCreateModal">
                            <i class="icon-xl la la-plus text-white mr-2"></i>Create Inventory Withdrawal Items
                        </x-jet-button>
        
                        <x-jet-dialog-modal wire:model="isModal">
                            <x-slot name="title">
                                {{ $inventoryWithdrawalItemId ? 'Edit' : 'Create' }} Inventory Withdrawal Items
                            </x-slot>
        
                            <x-slot name="content">
                                @include('livewire.inventory-withdrawals.items-create')
                            </x-slot>
        
                        </x-jet-dialog-modal>
                    </div>
                @endif

                @if (!$inventoryWithdrawal->is_submitted)
                    <div class="card-toolbar">
                        <a href="{{ route('inventoryWithdrawalItems.create', $inventoryWithdrawal->id) }}"
                            class="btn btn-primary d-flex">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Add Item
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
                                                    @money($inventoryWithdrawalItem->quantity * $inventoryWithdrawalItem->item->purchase_price ?? 0, 'PHP')
                                                </div>
                                            </td>
                 
                                            <td class="text-right">
                                                @if (!$inventoryWithdrawal->is_submitted && !$inventoryWithdrawalItem->generalInventory)
                                                    <div class="dropdown dropdown-inline">
                                                        <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                            <i class="ki ki-bold-more-ver"></i>
                                                        </a>
            
                                                        <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                            <ul class="navi navi-hover">
                                                                <li class="navi-item">
                                                                    <a wire:click="openEditModal({{ $inventoryWithdrawalItem->id }})" class="navi-link">
                                                                        <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                        <span class="navi-text">Edit </span>
                                                                    </a>
                                                                </li>
        
                                                                <li class="navi-item">
                                                                    <a wire:click="confirmDeleteInventoryWithdrawalItem({{ $inventoryWithdrawalItem->id }})"
                                                                        class="navi-link" style="cursor: pointer">
                                                                        <span class="navi-icon"><i class="la la-trash"></i></span>
                                                                        <span class="navi-text">Delete</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                @endif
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
</div>

@push('scripts')
    <script>
        window.addEventListener('swal:confirmDeleteInventoryWithdrawalItem', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete Inventory Withdrawal Item",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.inventoryWithdrawalItemId);
                }
            });
        });
    </script>
@endpush