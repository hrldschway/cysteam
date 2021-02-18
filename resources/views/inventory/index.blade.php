@extends('layouts.admin')

@section('title', 'Inventories')

@section('content')

@if(auth()->user()->isSuperAdmin())
    <div class="row">
        <div class="col-lg-12">
            <a class="btn btn-primary font-weight-bolder m-2 float-right" href="{{ route('inventories.export') }}">
                <i class="icon-xl la la-download"></i> Export
            </a>

            <a class="btn btn-primary font-weight-bolder m-2 float-right" href="{{ route('inventories.importForm') }}">
                <i class="icon-xl la la-upload"></i> Import
            </a>
        </div>
    </div>
@endif

<div class="d-flex justify-content-end">
    <div>
        <Label>Sort by Quantity: </Label>
        <a href="{{ route('inventories.index', ['sort' => 'desc'])}}" style="color:black">
            Highest <i class="icon-xl la la-long-arrow-up"></i> |
        </a>
        <a href="{{ route('inventories.index', ['sort' => 'asc'])}}" style="color:black">
             Lowest <i class="icon-xl la la-long-arrow-down"></i>
        </a>
    </div>
</div>
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Inventory
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('inventories.create') }}" class="btn btn-primary font-weight-bolder">
                <i class="icon-xl la la-plus" text-success mr-5></i>Create Inventory
            </a>
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        @if ($inventories->isNotEmpty())
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input type="text" class="form-control" name="searchLots" value="{{ request()->get('searchLots') }}" placeholder="Search for..."/>

                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endif
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if ($inventories->isNotEmpty())
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>ITEM NAME</th>
                                    <th>QUANTITY</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($inventories as $inventory)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">{{ strToUpper(substr($inventory->item->name, 0, 3)) }}</div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $inventory->item->name }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $inventory->quantity }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <a href="{{ route('inventories.item', $inventory->item->id) }}" class="btn btn-sm btn-clean btn-icon"> 
                                                <i class="la la-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $inventories->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div
{{-- Items Table --}}
{{-- <x-items-table 
    :items="$inventories" 
    :columns="['item:name', 'quantity']" 
    :actionLinks="['show']" 
    :header="['routeText' => 'Create Inventory']"
    :showRouteName="'inventories.item'" 
    :showRouteParameters="['findColumns' => ['item_id', 'item:name']]"/> --}}
{{-- Items Table --}}

@endsection


