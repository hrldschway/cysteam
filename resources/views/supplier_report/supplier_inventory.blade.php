@extends('layouts.admin_noside')

@section('title', 'Supplier Inventory')

@section('content')
<div>
    <div class="card card-custom mb-10 mt-5">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Inventory
                </h3>
            </div>
            <div class="d-flex justify-content-center pt-5">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input type="text" class="form-control" name="searchItem" value="{{ request()->searchItem }}" placeholder="Search for..."/>
    
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Items</th>
                                    <th class="text-center">Total Quantity</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($inventories as $inventory)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ strToUpper(substr($inventory->item->name, 0, 3)) }}
                                                    </div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        <a href="{{ route('items.show', $inventory->item_id) }}">
                                                            {{ $inventory->item->name }}
                                                        </a>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2 text-center">
                                                {{ round($inventory->quantity, 2) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @if (method_exists($inventories, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $inventories->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
