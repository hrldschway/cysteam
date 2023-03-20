<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="text-md">{{ session('message') }}</span>
            </div>
        </div>
    @endif 
    <div class="row"> 
        <div class="col-6">
            <div class="form-group">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" name="search" placeholder="Search for..." />
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Supplier Item
                        </h3>
                    </div>
        
                    <div class="card-toolbar">
                        <a href="{{ route('suppliers.itemsInventoryActivities', $supplier->id) }}" class="btn btn-primary font-weight-bolder float-right mr-2">
                            Items Inventory Activities
                        </a>
                        <a href="{{ route('suppliers.exportSupplierItem', $supplier->id) }}" class="btn btn-primary font-weight-bolder float-right mr-2">
                            <i class="icon-xl la la-receipt"></i> Export
                        </a>

                        <x-jet-button wire:click="openCreateModal">
                            <i class="icon-xl la la-plus text-white mr-2"></i>Add Supplier Item
                        </x-jet-button>
        
                        <x-jet-dialog-modal wire:model="isModal">
                            <x-slot name="title">
                                {{ $supplierItemId ? 'Edit' : 'Create' }} Supplier Item
                            </x-slot>
        
                            <x-slot name="content">
                                @if ($supplierItemId)
                                    @include('livewire.supplier-items.edit')
                                @else
                                    @include('livewire.supplier-items.create')
                                @endif
                            </x-slot>
        
                        </x-jet-dialog-modal>
                    </div>
                </div>
            
                <div class="card-body">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="col-md-12">
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th class="text-left">Name</th>
                                        <th class="text-center">Original Price</th>
                                        <th class="text-center">Discount</th>
                                        <th class="text-center">Discounted Price</th>
                                        <th class="text-left">Remarks</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($supplierItems as $supplierItem)
                                    <tr>
                                        <td class="text-left">
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ strToUpper(substr($supplierItem->item->name, 0, 3)) }}
                                                    </div>
                                                </div>
                                                <div class="ml-3">
                                                    <a href="{{ route('items.show', $supplierItem->item_id) }}" 
                                                        class="line-height-sm d-block pb-2">
                                                        {{ $supplierItem->item->name }}
                                                    </a>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            @money($supplierItem->price ?? 0, 'PHP')
                                        </td>

                                        <td class="text-center whitespace-no-wrap">
                                            @php
                                                $discountedPrice = $supplierItem->price;
                                                if (isset($supplierItem->supplierItemDiscounts)) {
                                                    foreach ($supplierItem->supplierItemDiscounts as $supplierItemDiscount) {
                                                        if ($supplierItemDiscount->discount > 0) {
                                                            if ($supplierItemDiscount->is_percentage) {
                                                                $discountedPrice = $discountedPrice - $discountedPrice * ($supplierItemDiscount->discount / 100);
                                                                echo "Less $supplierItemDiscount->discount% (" . number_format($discountedPrice, 2) . ') <br>';
                                                            } else {
                                                                $discountedPrice = $discountedPrice - $supplierItemDiscount->discount;
                                                                echo "Less $supplierItemDiscount->discount (" . number_format($discountedPrice, 2) . ')';
                                                            }
                                                        }
                                                    }
                                                }
                                                if (isset($supplier->supplierDiscounts)) {
                                                    if ($supplier->is_trailing_discount) {
                                                        foreach ($supplier->supplierDiscounts as $supplierDiscount) {
                                                            if ($supplierDiscount->discount > 0) {
                                                                if ($supplierDiscount->is_percentage) {
                                                                    $discountedPrice = $discountedPrice - $discountedPrice * ($supplierDiscount->discount / 100);
                                                                    echo "Less $supplierDiscount->discount% (" . number_format($discountedPrice, 2) . ') <br>';
                                                                } else {
                                                                    $discountedPrice = $discountedPrice - $supplierDiscount->discount;
                                                                    echo "Less $supplierDiscount->discount (" . number_format($discountedPrice, 2) . ')';
                                                                }
                                                            } 
                                                        }
                                                    } else {
                                                        $sumOfDiscounts = $supplier->supplierDiscounts->sum('discount');
                                                        echo "Less $sumOfDiscounts% (" . number_format($supplierItem->discounted_price, 2) . ') <br>';
                                                    }
                                                }
                                            @endphp
                                        </td>

                                        <td class="text-center">
                                            @money($supplierItem->discounted_price ?? 0, 'PHP')
                                        </td>

                                        <td class="text-left">
                                            {{ $supplierItem->remarks }}
                                        </td>

                                        <td class="text-right">
                                            <div class="d-inline-flex">
                                                <a href="{{ route('supplierItems.show', [$supplier->id, $supplierItem->id]) }}"
                                                    class="btn btn-sm btn-clean btn-icon">
                                                    <i class="la la-eye"></i>
                                                </a>

                                                <a wire:click="openEditModal({{ $supplierItem->id }})" class="btn btn-sm btn-clean btn-icon">
                                                    <i class="la la-edit"></i>
                                                </a>
        
                                                <button wire:click="confirm({{ $supplierItem->id }})"  class="btn btn-sm btn-clean btn-icon" type="submit">
                                                    <i class="la la-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            @if(method_exists($supplierItems, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $supplierItems->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete supplier item!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.supplierItemId);
                }
            });
        });
    </script>
@endpush