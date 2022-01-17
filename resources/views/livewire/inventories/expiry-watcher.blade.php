<div class="card card-custom mb-10 mt-5">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Expiry Watcher
            </h3>
        </div>
        <div class="card-title">
            <div class="input-group">
                <input wire:model.debounce.500ms="search" type="text" class="form-control" placeholder="Search for..."/>

                <div class="input-group-append">
                    <button class="btn btn-sm btn-secondary" type="submit">Search</button>
                </div>
            </div>
        </div>
        <div class="card-toolbar d-flex justify-content-end align-items-center col-md-6">
            <div class="col-md-8">
                <div wire:ignore>
                    <div class="input-group">
                        <select
                        wire:model="selectedFilter" name="filter" id="filter"
                            class="form-control searchable-select" style="width: 70%">
                            <option value="Upcoming">Unexpired</option>
                            <option value="Expired">Expired</option>
                            <option value="NoDate">No expiration date</option>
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

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    <!--begin: Datatable-->
                    <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Quantity</th>
                                <th>Lot Number</th>
                                <th>Expiration Date</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($inventories as $inventory)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if((method_exists($inventory->item, 'thumbnails') && $inventory->item->thumbnails()->isNotEmpty()))
                                            <img src="{{ $inventory->item->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" style="height: 50px">
                                        @else
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    @if($inventory->item)
                                                        {{ strToUpper(substr($inventory->item->name, 0, 3)) }}
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @if($inventory->item)
                                                    <a href="{{ route('items.show', $inventory->item->id) }}">
                                                        {{ $inventory->item->name }} 
                                                    </a>
                                                @endif
                                            </span>
                                            <span class="text-sm text-muted">{{ $inventory->item->item_code }}</span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-md d-block pb-2">
                                                {{ $inventory->quantity }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-md d-block pb-2">
                                                {{ $inventory->lot_number }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @if ($inventory->expiration_at)
                                                    {{ Carbon\Carbon::parse($inventory->expiration_at)->format('F j, Y') }}
                                                @endif
                                            </span>
                                        </div>
                                    </div>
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
