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
                        <table class="table table-head-custom table-head-bg table-borderless table-vertical-center">
                            <theader>
                            <tr>
                                    <th>
                                        <div>
                                            <h5>Medicine</h5>
                                        </div>
                                    </th>
                                    <th>
                                        <div>
                                            <h5>Purchase Price</h5>
                                        </div>
                                    </th>
                                    <th>
                                        <div>
                                            <h5>Cost Price</h5>
                                        </div>
                                    </th>
                                    <th>
                                        <div>
                                            <h5>Item Price</h5>
                                        </div>
                                    </th>
                                    <th>
                                        <div>
                                            <h5>Quantity</h5>
                                        </div>
                                    </th>
                                    <th>
                                        <div>
                                            <h5>Warehouse</h5>
                                        </div>
                                    </th>
                                    <th>
                                        <div>
                                            <h5>Purchase Date</h5>
                                        </div>
                                    </th>
                                    <th>
                                        <div>
                                            <h5>Expiration Date</h5>
                                        </div>
                                    </th>
                                    <th style="width: 150px"></th>
                                </tr>
                            </theader>
                            <tbody>
                                <tr>
                                    <td class="pl-0 py-8">
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 flex-shrink-0 mr-4">
                                                <div class="symbol-label" style="background-image: url('assets/media/stock-600x400/img-26.jpg')"></div>
                                            </div>

                                            <div>
                                                <a href="#" class="text-dark-75 font-weight-bolder text-hover-primary mb-1 font-size-lg">Gamot</a>
                                                <span class="text-muted font-weight-bold d-block">Gamot</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                         <span class="text-muted font-weight-bold d-block">Gamot</span>
                                    </td>

                                    <td>
                                         <span class="text-muted font-weight-bold d-block">asdasd</span>
                                    </td>

                                    <td>
                                         <span class="text-muted font-weight-bold d-block">Gamot</span>
                                    </td>

                                    <td>
                                         <span class="text-muted font-weight-bold d-block">Gamot</span>
                                    </td>

                                    <td>
                                         <span class="text-muted font-weight-bold d-block">asdasd</span>
                                    </td>

                                    <td>
                                         <span class="text-muted font-weight-bold d-block">Gamot</span>
                                    </td>

                                    <td>
                                         <span class="text-muted font-weight-bold d-block">Gamot</span>
                                    </td>
                                    <td class="text-right pr-0">
                                        <a href="#" class="btn btn-icon btn-light btn-hover-primary btn-sm mr-3">
                                            <i class="icon-xl la la-edit" mr-5></i>
                                        </a>
                                        <a href="#" class="btn btn-icon btn-light btn-hover-primary btn-sm mr-3">
                                            <i class="icon-xl la la-eye" mr-5></i>
                                        </a>
                                        <a href="#" class="btn btn-icon btn-light btn-hover-danger btn-sm">
                                            <i class="icon-xl la la-trash" mr-5></i>
                                        </a>
                                    </td>
                                </tr>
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


