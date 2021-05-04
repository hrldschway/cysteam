<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Warehouse Bad Stocks
            </h3>
        </div>
    </div>
    <div class="card-body">
        {{-- <div class="w-100">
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
        </div> --}}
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
                            @foreach ($badStocks as $badStock)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        {{-- @if((method_exists($badStock->item, 'thumbnails') && $badStock->item->thumbnails()->isNotEmpty()))
                                            <img src="{{ $badStock->item->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" style="height: 50px">
                                        @else --}}
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{-- @if($badStock->item) --}}
                                                        {{ strToUpper(substr($badStock->name, 0, 3)) }}
                                                    {{-- @endif --}}
                                                </div>
                                            </div>
                                        {{-- @endif --}}
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{-- @if($badStock->item) --}}
                                                    <a href="">
                                                        {{ $badStock->name }}
                                                    </a>
                                                {{-- @endif --}}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    {{ round($badStock->quantity, 2) }} 
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if(method_exists($badStocks, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $badStocks->links() }}
                    </div>
                    @endif 
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>