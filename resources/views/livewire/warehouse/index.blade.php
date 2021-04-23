<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Warehouse
                </h3>
            </div>
            <div class="card-toolbar">
                {{-- <div wire:ignore>
                    <div class="input-group mr-5">
                        <select wire:model="sortBy" name="sort" id="sort" class="form-control searchable-select">
                            <option value="inventories.quantity-desc">Highest to Lowest Qty</option>
                            <option value="inventories.quantity-asc">Lowest to Highest Qty</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Sort by<i class="la la-filter"></i></span>
                        </div>
                    </div>
                </div> --}}
                <a href="{{ route('warehouses.create') }}" class="btn btn-primary font-weight-bolder">
                    <i class="icon-xl la la-plus" text-success mr-5></i> Create Warehouse
                </a>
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
                                    <th></th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($warehouses as $warehouse)
                                <tr>
                                    <td class="text-left">
                                        {{ $warehouse->name  }}
                                    </td>

                                    <td class="text-center">
                                        {{ $warehouse->inventories->count()  }}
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
    
                                            <form class="d-inline" action="{{ route('warehouses.destroy', $warehouse->id) }}"
                                                method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                                    <i class="la la-trash"></i>
                                                </button>
                                            </form>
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
