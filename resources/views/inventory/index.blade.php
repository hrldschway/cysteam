@extends('layouts.admin')

@section('title', 'Create Inventory')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <!--begin::Advance Table Widget 3-->
            <div class="card card-custom gutter-b">
                <!--begin::Header-->
                <div class="card-header border-0 py-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label font-weight-bolder text-dark">Inventory</span>
                    </h3>
                    <div class="card-toolbar">
                        <a href="{{ route('inventories.create') }}" class="btn btn-success font-weight-bolder font-size-sm">
                            <i class="icon-xl la la-plus" text-success mr-5></i>
                            Create Inventory
                        </a>
                    </div>
                </div>
                <!--end::Header-->

                <!--begin::Body-->
                <div class="card-body pt-0 pb-3">
                    <!--begin::Table-->
                    <div class="table-responsive">
<<<<<<< HEAD
                        <table class="table table-head-custom table-head-bg table-borderless table-vertical-center">
                            <theader>
=======
                        <table class="table table-head-custom table-borderless table-vertical-center text-center table-striped">
                            <thead class="bg-white">
>>>>>>> cd6d818c4598315a6a1a66cc69fd6a5923214db4
                                <tr>
                                    <th>
                                        <span class="h7">Medicine</span>
                                    </th>
                                    <th>
                                        <span class="h7">Purchase Price</span>
                                    </th>
                                    <th>
                                        <span class="h7">Cost Price</span>
                                    </th>
                                    <th>
                                        <span class="h7">Item Price</span>
                                    </th>
                                    <th>
                                        <span class="h7">Quantity</span>
                                    </th>
                                    <th>
<<<<<<< HEAD
                                        <div>
                                            <h5>Trade Type</h5>
                                        </div>
                                    </th>
                                    <th>
                                        <div>
                                            <h5>Warehouse</h5>
                                        </div>
=======
                                        <span class="h7">Warehouse</span>
>>>>>>> cd6d818c4598315a6a1a66cc69fd6a5923214db4
                                    </th>
                                    <th>
                                        <span class="h7">Purchase Date</span>
                                    </th>
                                    <th>
<<<<<<< HEAD
                                        <div>
                                            <h5>State</h5>
                                        </div>
=======
                                        <span class="h7">Expiration Date</span>
>>>>>>> cd6d818c4598315a6a1a66cc69fd6a5923214db4
                                    </th>
                                    <th style="width: 150px"></th>
                                </tr>
                            </thead>
                            <tbody>
<<<<<<< HEAD
                                @foreach ($inventories as $inventory)
                                    <tr>
                                        <td class="pl-0 py-8">
                                            <div class="d-flex align-items-center ">
                                                <div class="symbol symbol-50 flex-shrink-0 mr-4">
                                                    <div class="symbol-label" style="background-image: url('assets/media/stock-600x400/img-26.jpg')"></div>
                                                </div>
=======
                                <tr>
                                    <td class="pl-0 py-8">
                                        <div class="d-flex align-items-center pl-3">
                                            <div class="symbol symbol-50 flex-shrink-0 mr-4">
                                                <div class="symbol-label" style="background-image: url('assets/media/stock-600x400/img-26.jpg')"></div>
                                            </div>
>>>>>>> cd6d818c4598315a6a1a66cc69fd6a5923214db4

                                                <div>
                                                    <a href="{{ route('inventories.show', $inventory->id) }}" class="text-dark-75 font-weight-bolder text-hover-primary mb-1 font-size-lg">{{ $inventory->medicine->name }}</a>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-muted font-weight-bold d-block">{{ $inventory->purchase_price }}</span>
                                        </td>

                                        <td>
                                            <span class="text-muted font-weight-bold d-block">{{ $inventory->cost_price }}</span>
                                        </td>

                                        <td>
                                            <span class="text-muted font-weight-bold d-block">{{ $inventory->item_price }}</span>
                                        </td>

                                        <td>
                                            <span class="text-muted font-weight-bold d-block">{{ $inventory->quantity }}</span>
                                        </td>

                                        <td>
                                            <span class="text-muted font-weight-bold d-block">{{ $inventory->trade_type }}</span>
                                        </td>

                                        <td>
                                            <span class="text-muted font-weight-bold d-block">{{ $inventory->warehouse }}</span>
                                        </td>

<<<<<<< HEAD
                                        <td>
                                            <span class="text-muted font-weight-bold d-block">{{ $inventory->purchase_date}}</span>
                                        </td>
                                        <td>
                                            <span class="text-muted font-weight-bold d-block">{{ $inventory->state }}</span>
=======
                                    <td>
                                         <span class="text-muted font-weight-bold d-block">Gamot</span>
                                    </td>
                                    <td class="text-right pr-3">
                                        <a href="#" class="btn btn-icon btn-light btn-hover-primary btn-sm mr-3">
                                            <i class="icon-xl la la-edit" mr-5></i>
                                        </a>
                                        <a href="#" class="btn btn-icon btn-light btn-hover-primary btn-sm mr-3">
                                            <i class="icon-xl la la-eye" mr-5></i>
                                        </a>
                                        <a href="#" class="btn btn-icon btn-light btn-hover-danger btn-sm">
                                            <i class="icon-xl la la-trash" mr-5></i>
                                        </a>
>>>>>>> cd6d818c4598315a6a1a66cc69fd6a5923214db4
                                    </td>
                                        <td class="text-right pr-0">
                                            <a href="{{ route('inventories.edit', $inventory->id) }}" class="btn btn-icon btn-light btn-hover-primary btn-sm mr-3">
                                                <i class="icon-xl la la-edit" mr-5></i>
                                            </a>
                                            <a href="{{ route('inventories.show', $inventory->id) }}" class="btn btn-icon btn-light btn-hover-primary btn-sm mr-3">
                                                <i class="icon-xl la la-eye" mr-5></i>
                                            </a>
                                            <form class="d-inline" action="{{ route('inventories.destroy', $inventory->id)}}" method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-icon btn-light btn-hover-danger btn-sm" type="submit">
                                                    <i class="icon-xl la la-trash" mr-5></i>
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!--end::Table-->
                </div>
                <!--end::Body-->
            </div>
            <!--end::Advance Table Widget 3-->
        </div>
    </div>
</div>
@endsection


