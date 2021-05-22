<div class="card card-custom mb-10 row">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Trucking Item
            </h3>
        </div>
        <div class="card-toolbar">
            @if ($trucking->is_closed != 1 && !$isTruckingItemFinalized)
            <a href="{{ route('truckingItems.create', $trucking->id) }}"
                class="ml-3 btn btn-primary font-weight-bolder">
                <i class="icon-xl la la-plus" text-success mr-5></i>Add Item
            </a>
            @endif
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        <div class="w-100">
            <form action="" method="GET">
                <div class="form-group">
                    <div class="input-group">
                        <input wire:model="search" type="text" class="form-control" name="search"
                        value="{{ request()->get('searchTruckingItems') }}" placeholder="Search for..." />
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
                    @foreach($truckingItemErrorMessages as $truckingItemErrorMessage)
                    <div class="alert alert-danger" role="alert">
                        {{ $truckingItemErrorMessage }}
                    </div>
                    @endforeach

                    @if($statusMessage)
                    <div class="alert alert-success" role="alert">
                        {{ $statusMessage }}
                    </div>
                    @endif

                    @if ($truckingItems->isNotEmpty())
                    <table
                        class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th width="40%">Item</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-center">Unit Of Measurement</th>
                                <th class="text-center">Total Price</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($truckingItems as $truckingItem)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if ($truckingItem->item->thumbnails()->isNotEmpty())
                                        <img src="{{ Storage::url($truckingItem->item->thumbnails()->first()->id . '/conversions/thumbnail/' . $truckingItem->item->thumbnails()->first()->file_name) }}"
                                            class="img-thumbnail text-center" style="height: 60px"
                                            alt="{{ $truckingItem->item->name }} image.">
                                        @else
                                        <div class="symbol symbol-60 symbol-light-success">
                                            <div class="symbol-label font-size-h5">
                                                {{ strToUpper(substr($truckingItem->item->name, 0, 3)) }}
                                            </div>
                                        </div>
                                        @endif
                                        <div class="ml-3">
                                            <a href="{{ route('items.show', $truckingItem->item->id) }}">
                                                {{ $truckingItem->item->name }}
                                            </a>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-center">
                                        @foreach($truckingItem->sizes as $size)
                                        <span class="form-control border-0">
                                            {{ $size->pivot->total }}
                                        </span>
                                        @endforeach
                                        @if($truckingItem->piece_quantity > 0)
                                        <span class="form-control border-0">
                                            {{ $truckingItem->piece_quantity }}
                                        </span>
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    <div class="text-center">
                                        @foreach($truckingItem->sizes as $size)
                                            @if($size->pivot->total > 1)
                                            {{ Str::plural($size->unit_of_measurement) }}
                                            @else
                                            {{ $size->unit_of_measurement }}
                                            @endif
                                        @endforeach
                                        @if($truckingItem->piece_quantity > 0)
                                            @if($truckingItem->piece_quantity > 1)
                                            {{ Str::plural('PCS') }}
                                            @else
                                            PC
                                            @endif
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    <div class="text-center">
                                        @foreach($truckingItem->sizes as $size)
                                        <span class="form-control border-0">
                                            @money((($truckingItem->price / $truckingItem->quantity)
                                            * ($size->total_quantity) * 1.12) ?? 0, 'PHP')
                                        </span>
                                        @endforeach
                                        @if($truckingItem->piece_quantity > 0)
                                        <span class="form-control border-0">
                                            @money((($truckingItem->price / $truckingItem->quantity)
                                            * $truckingItem->piece_quantity * 1.12) ?? 0, 'PHP')
                                        </span>
                                        @endif
                                    </div>
                                </td>
                                @if ($trucking->is_closed != 1 && $truckingItem->inventories->isEmpty())
                                <td class="text-right">
                                    <a href="{{ route('truckingItems.edit', [$trucking->id, $truckingItem->id]) }}"
                                        class="btn btn-sm btn-clean btn-icon">
                                        <i class="la la-edit"></i>
                                    </a>

                                    <form class="d-inline" action="{{ route('truckingItems.destroy', [$trucking->id, $truckingItem->id]) }}"
                                        method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                            <i class="la la-trash"></i>
                                        </button>
                                    </form>
                                </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center">
                        {{ $truckingItems->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
