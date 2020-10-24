@extends('layouts.admin')

@section('title', 'Create Shelve')

@section('content')

{{-- {{ dd($medicines) }} --}}

<div class="row">
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    @foreach ($medicines as $medicine)
                    <div class="col-md-4">
                        <div class="d-flex mb-10">
                            <div class="symbol symbol-50 symbol-2by3 flex-shrink-0 mr-2">
                                <div class="d-flex flex-column">
                                    <div class="symbol-label mb-3"
                                        style="background-image: url(https://teens.drugabuse.gov/sites/default/files/images/prescription_medicine_bottles.jpg)">
                                    </div>
                                    <a href="#" class="btn btn-light-primary font-weight-bolder py-2 font-size-sm jqueryAddToCart" data-medicine="{{ $medicine->id }}">+ Cart</a>
                                </div>
                            </div>
                            <div class="d-flex flex-column flex-grow-1 my-lg-0 m-1 pr-1">
                                <a href="http://princemark-backend.test/medicines/3"
                                    class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg">
                                    {{ $medicine->name }}
                                </a>
                                <span class="text-muted font-weight-bold font-size-lg">
                                    <span class="text-dark-75 font-weight-bolder">{{ $medicine->item_price }}</span>
                                </span>
                                <span class="text-muted font-size-sm">
                                    Generic Name: 
                                    <div>{{ $medicine->generic_name }}</div>
                                </span>
                                <span class="text-muted font-size-sm mb-3">
                                    Qty: {{ $medicine->inventories->sum('quantity') }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-center"></div>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card card-custom gutter-b">
            <!--begin::Header-->
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column mb-5">
                    <span class="card-label font-weight-bolder text-dark mb-1">Cart</span>
                    <span class="text-muted mt-2 font-weight-bold font-size-sm">Basket</span>
                </h3>
            </div>
            <!--end::Header-->

            <!--begin::Body-->
            <div class="card-body">
                <!--begin::Shopping Cart-->
                <div class="table-responsive">
                    <table class="table">
                        <!--begin::Cart Header-->
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-center">Qty</th>
                                <th class="text-right">Price</th>
                                <th></th>
                            </tr>
                        </thead>
                        <!--end::Cart Header-->

                        <tbody>
                            <!--begin::Cart Content-->
                            <tr>
                                <td class="d-flex align-items-center font-weight-bolder">
                                    <!--begin::Symbol-->
                                    <div class="symbol symbol-60 flex-shrink-0 mr-4 bg-light">
                                        <div class="symbol-label" style="background-image: url('assets/media/products/11.png')"></div>
                                    </div>
                                    <!--end::Symbol-->
                                    <a href="#" class="text-dark text-hover-primary">Street Sneakers</a>
                                </td>
                                <td class="text-center align-middle">
                                    <a href="javascript:;" class="btn btn-xs btn-light-success btn-icon mr-2"><i class="ki ki-minus icon-xs"></i></a>
                                    <span class="mr-2 font-weight-bolder">1</span>
                                    <a href="javascript:;" class="btn btn-xs btn-light-success btn-icon"><i class="ki ki-plus icon-xs"></i></a>
                                </td>
                                <td class="text-right align-middle font-weight-bolder font-size-h5">
                                    $90.00
                                </td>
                                <td class="text-right align-middle">
                                    <a href="#" class="btn btn-danger font-weight-bolder font-size-sm">
                                        X
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td class="d-flex align-items-center font-weight-bolder">
                                    <!--begin::Symbol-->
                                    <div class="symbol symbol-60 flex-shrink-0 mr-4 bg-light">
                                        <div class="symbol-label" style="background-image: url('assets/media/products/2.png')"></div>
                                    </div>
                                    <!--end::Symbol-->
                                    <a href="#" class="text-dark text-hover-primary"> Headphones</a>
                                </td>
                                <td class="text-center align-middle">
                                    <a href="javascript:;" class="btn btn-xs btn-light-success btn-icon mr-2"><i class="ki ki-minus icon-xs"></i></a>
                                    <span class="mr-2 font-weight-bolder">1</span>
                                    <a href="javascript:;" class="btn btn-xs btn-light-success btn-icon"><i class="ki ki-plus icon-xs"></i></a>
                                </td>
                                <td class="text-right align-middle font-weight-bolder font-size-h5">
                                    $449.00
                                </td>
                                <td class="text-right align-middle">
                                    <a href="#" class="btn btn-danger font-weight-bolder font-size-sm">
                                        X
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td class="d-flex align-items-center font-weight-bolder">
                                    <!--begin::Symbol-->
                                    <div class="symbol symbol-60 flex-shrink-0 mr-4 bg-light">
                                        <div class="symbol-label" style="background-image: url('assets/media/products/1.png')"></div>
                                    </div>
                                    <!--end::Symbol-->
                                    <a href="#" class="text-dark text-hover-primary"> Smartwatch</a>
                                </td>
                                <td class="text-center align-middle">
                                    <a href="javascript:;" class="btn btn-xs btn-light-success btn-icon mr-2"><i class="ki ki-minus icon-xs"></i></a>
                                    <span class="mr-2 font-weight-bolder">1</span>
                                    <a href="javascript:;" class="btn btn-xs btn-light-success btn-icon"><i class="ki ki-plus icon-xs"></i></a>
                                </td>
                                <td class="text-right align-middle font-weight-bolder font-size-h5">
                                    $999.00
                                </td>
                                <td class="text-right align-middle">
                                    <a href="#" class="btn btn-danger font-weight-bolder font-size-sm">
                                        X
                                    </a>
                                </td>
                            </tr>
                            <!--end::Cart Content-->

                        </tbody>
                    </table>
                </div>
                <!--end::Shopping Cart-->











                <!--begin::Item-->
                {{-- <div class="d-flex mb-8">
                    <!--begin::Symbol-->
                    <div class="symbol symbol-50 symbol-2by3 flex-shrink-0 mr-4">
                        <div class="d-flex flex-column">
                            <div class="symbol-label mb-3"
                                style="background-image: url('https://medlineplus.gov/images/Medicines.jpg')"></div>
                            <a href="#" class="btn btn-light-primary font-weight-bolder py-2 font-size-sm">Edit</a>
                        </div>
                    </div>
                    <!--end::Symbol-->

                    <!--begin::Title-->
                    <div class="d-flex flex-column flex-grow-1 my-lg-0 my-2 pr-3">
                        <a href="#" class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg mb-2">
                            Med 1
                        </a>
                        <span class="text-muted font-weight-bold font-size-sm mb-3">
                            Medicine description here
                        </span>
                        <span class="text-muted font-weight-bold font-size-lg">
                            Quantity: <span class="text-dark-75 font-weight-bolder">3</span>
                        </span>
                        <span class="text-muted font-weight-bold font-size-lg">
                            Price: <span class="text-dark-75 font-weight-bolder">PHP 99.00</span>
                        </span>
                    </div>
                    <!--end::Title-->
                </div> --}}
                <!--end::Item-->

            </div>
            <!--end::Body-->
        </div>
    </div>
</div>
@endsection
