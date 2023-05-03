<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="text-md">{{ session('message') }}</span>
            </div>
        </div>
    @endif 

    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Inventory Withdrawal
                </h3>
            </div>
            
            <div class="card-toolbar">
                <x-jet-button wire:click="openCreateModal">
                    <i class="icon-xl la la-plus text-white mr-2"></i>Create Inventory Withdrawal
                </x-jet-button>

                <x-jet-dialog-modal wire:model="isModal">
                    <x-slot name="title">
                        {{ $inventoryWithdrawalId ? 'Edit' : 'Create' }} Inventory Withdrawal
                    </x-slot>

                    <x-slot name="content">
                        @include('livewire.inventory-withdrawals.create')
                    </x-slot>

                </x-jet-dialog-modal>
            </div>
        </div>
        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input wire:model="search" type="text" class="form-control" name="search"
                                    value="{{ request()->get('search') }}" placeholder="Search for..."
                                 />
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($inventoryWithdrawals->isNotEmpty())
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Employee</th>
                                        <th>Supplier</th>
                                        <th>Description</th>
                                        <th>Total Cost</th>
                                        <th>Total Sales</th>
                                        <th>Date</th>
                                        <th>Group</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($inventoryWithdrawals as $inventoryWithdrawal)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ strToUpper(substr($inventoryWithdrawal->employee->first_name, 0, 3)) }}</div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        <a href="{{ route('employees.show', $inventoryWithdrawal->employee->id) }}">
                                                            {{ $inventoryWithdrawal->employee->first_name . ' ' . $inventoryWithdrawal->employee->last_name }}
                                                        </a>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            @if($inventoryWithdrawal->supplier)
                                                <a href="{{ route('suppliers.show', $inventoryWithdrawal->supplier->id) }}">
                                                    {{ $inventoryWithdrawal->supplier->name }}
                                                </a>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $inventoryWithdrawal->description }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($inventoryWithdrawal->total_amount ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($inventoryWithdrawal->total_sales ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            @if($inventoryWithdrawal->date)
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ Carbon\Carbon::parse($inventoryWithdrawal->date)->format('F j, Y') }}
                                                    </span>
                                                </div>
                                            </div>
                                            @endIf
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    @if ($inventoryWithdrawal->inventoryWithdrawalGroups->isNotEmpty())
                                                        @php
                                                            $inventoryWithdrawalGroup = $inventoryWithdrawal->inventoryWithdrawalGroups()->first();
                                                        @endphp
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            <a
                                                                href="{{ route('inventoryWithdrawalGroups.show', $inventoryWithdrawalGroup->id) }}">
                                                                {{ $inventoryWithdrawalGroup->name }}
                                                            </a>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <td class="text-right">
                                            <div class="dropdown dropdown-inline">
                                                <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="ki ki-bold-more-ver"></i>
                                                </a>
    
                                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                    <ul class="navi navi-hover">
                                                        <li class="navi-item">
                                                            <a href="{{ route('inventoryWithdrawals.show', $inventoryWithdrawal->id) }}" class="navi-link">
                                                                <span class="navi-icon"><i class="la la-eye"></i></span>
                                                                <span class="navi-text">View</span>
                                                            </a>
                                                        </li>
    
                                                        @if (!$inventoryWithdrawal->is_submitted)
                                                            <li class="navi-item">
                                                                <a wire:click="openEditModal({{ $inventoryWithdrawal->id }})" class="navi-link" style="cursor: pointer">
                                                                    <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                    <span class="navi-text">Edit </span>
                                                                </a>
                                                            </li>
                                                        @endif

                                                        @if (!$inventoryWithdrawal->inventoryWithdrawalItems->count())
                                                            <li class="navi-item">
                                                                <a wire:click="confirmDeleteInventoryWithdrawal({{ $inventoryWithdrawal->id }})"
                                                                    class="navi-link" style="cursor: pointer">
                                                                    <span class="navi-icon"><i class="la la-trash"></i></span>
                                                                    <span class="navi-text">Delete</span>
                                                                </a>
                                                            </li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-center">
                                {{ $inventoryWithdrawals->links() }}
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
        window.addEventListener('swal:confirmDeleteInventoryWithdrawal', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete inventory withdrawals",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.inventoryWithdrawalId);
                }
            });
        });
    </script>
@endpush