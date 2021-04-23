<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Inventory
                </h3>
            </div>
        </div>
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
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
                    <div class="col-md-12">
                        {{-- @if ($inventories->isNotEmpty()) --}}
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Quantity</th>
                                </tr>
                            </thead>
                        
                            <tbody>
                                @foreach ($inventories as $inventory)
                                    <tr>
                                        <td>
                                            {{ $inventory->item->name }}
                                        </td>

                                        <td class="text-center">
                                            {{ $inventory->quantity }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        {{-- @endif --}}
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $inventories->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
