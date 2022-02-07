<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Items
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
                    <div class="col-sm-12 table-responsive">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <thead>
                                <th class="text-left">Item</th>
                                <th class="text-left">Item Code</th>
                                <th class="text-left">Brand</th>
                                <th class="text-left">Section</th>
                                <th class="text-left">Price</th>
                                <th class="text-center">Costing Method</th>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                <tr>
                                    <td class="text-left">
                                        <div class="d-flex align-items-center">
                                            @if((method_exists($item, 'thumbnails') && $item->thumbnails()->isNotEmpty()))
                                            <img src="{{ $item->thumbnails()->first()->thumbnail_url }}"
                                                class="img-thumbnail text-center" style="height: 50px">
                                            @else
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ strToUpper(substr($item->name, 0, 3)) }}
                                                </div>
                                            </div>
                                            @endif
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $item->name }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="text-left">
                                        {{ $item->item_code }}
                                    </td>

                                    <td class="text-left">
                                        @if ($item->brand)
                                        {{ $item->brand->name }}
                                        @endif
                                    </td> 
                                   
                                    <td class="text-left">
                                        @if ($item->section)
                                        {{ $item->section->name }}
                                        @endif
                                    </td>

                                    <td class="text-left">
                                        @money($item->price ?? 0, 'PHP')
                                    </td>

                                    <td class="text-center">
                                        {{ $item->costing_method }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if(method_exists($items, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $items->links() }}
                        </div>
                        @endif
                        <!--end: Datatable-->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
