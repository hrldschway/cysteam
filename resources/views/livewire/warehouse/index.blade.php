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
                    Warehouse
                </h3>
            </div>
            <div class="card-toolbar">
                <x-jet-button wire:click="openCreateModal">
                    <i class="icon-xl la la-plus text-white mr-2"></i>Create Brand
                </x-jet-button>

                <x-jet-dialog-modal wire:model="isModal">
                    <x-slot name="title">
                        {{ $brandId ? 'Edit' : 'Create' }} Brand
                    </x-slot>

                    <x-slot name="content">
                        @include('livewire.brands.create')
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
                                <input wire:model="search" type="text" class="form-control" name="search" placeholder="Search for..." />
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
                        @if($warehouses->isNotEmpty())
                        <!--begin: Datatable-->
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th class="text-left">Name</th>
                                    <th class="text-center">No. of Items</th>
                                    <th class="text-center">Bad Stocks</th>
                                    <th></th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($warehouses as $warehouse)
                                <tr>
                                    <td class="text-left">
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    @if($warehouse)
                                                        {{ strToUpper(substr($warehouse->name, 0, 3)) }}
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $warehouse->name  }}
                                                    </span>
                                                    <span class="text-muted font-weight-bold">
                                                        #{{ $warehouse->id }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        {{ $warehouse->inventories->count()  }}
                                    </td>

                                    <td class="text-center">
                                        {{ $warehouse->bad_stock_quantity }}
                                    </td>
    
                                    <td class="text-right">
                                        <div class="d-inline-flex">
                                            <a href="{{ route('warehouses.show', $warehouse->id) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>
    
                                            <a href="{{ route('warehouses.edit', $warehouse->id) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-edit"></i>
                                            </a>
    
                                            <button wire:click="confirm({{ $warehouse->id }})" class="btn btn-sm btn-clean btn-icon" type="submit">
                                                <i class="la la-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @endif
    
                        @if(method_exists($warehouses, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $warehouses->links() }}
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
        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete warehouse!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.warehouseId);
                }
            });
        });
    </script>
@endpush