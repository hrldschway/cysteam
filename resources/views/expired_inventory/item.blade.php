@extends('layouts.admin')

@section('title', 'Expired Inventories of ' . $item->name)

@section('content')

<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">Expired Inventory</h3>
        </div>
    </div>

    <div class="card-body">
        <div class="row justify-content-end">
            <div class="w-100">
                <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" name="searchExpiredInventory" value="{{ request()->get('searchExpiredInventory') }}" placeholder="Search for..."/>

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
                    @if($expiredInventories->isNotEmpty())
                        <!--begin: Datatable-->
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Purchase Price</th>
                                    <th>Quantity</th>
                                    <th>Warehouse</th>
                                    <th>Due Date Date</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($expiredInventories as $expiredInventory)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($expiredInventory->item->thumbnails()->isNotEmpty())
                                                    <img src="{{ $expiredInventory->item->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" style="height: 50px" alt="{{ $expiredInventory->item->name }} photo.">
                                                @else
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($expiredInventory->item->name, 0, 3)) }}
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        <a href="{{ route('items.show', $expiredInventory->item->id) }}">{{ $expiredInventory->item->name }}</a>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($expiredInventory->purchase_price ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $expiredInventory->quantity }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>


                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @if ($expiredInventory->warehouse)
                                                            <a href="{{ route('warehouses.show', $expiredInventory->warehouse->id) }}">{{ $expiredInventory->warehouse->name }}</a>
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ date('F j, Y', strtotime($expiredInventory->expiration_date)) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="d-inline-flex">
                                            <a href="{{ route('expiredInventories.show', $expiredInventory->id) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                    @if(method_exists($expiredInventories, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $expiredInventories->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

