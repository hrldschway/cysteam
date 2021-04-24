<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Warehouse Inventory
            </h3>
        </div>
    </div>
    <div class="card-body">
        <div class="w-100">
            <form action="" method="GET">
                <div class="form-group">
                    <div class="input-group">
                        <input wire:model="search" type="text" class="form-control" name="searchWarehouseInventories"
                        value="{{ request()->get('searchWarehouseInventories') }}" placeholder="Search for..." />
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="dataTables_wrapper dt-bootstrap4 no-footer d-flex flex-col">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <thead>
                            <th>Item</th>
                            <th>Quantity</th>
                        </thead>
                        <tbody>
                            @foreach ($inventories as $inventory)
                            <tr>
                                <td>
                                    {{ $inventory->item->name }}
                                </td>
                                <td>
                                    {{ $inventory->quantity }} 
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if(method_exists($inventories, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $inventories->links() }}
                    </div>
                    @endif
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>