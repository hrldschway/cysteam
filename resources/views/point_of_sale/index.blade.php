@extends('layouts.admin')

@section('title', 'Create Shelve')

@section('content')

{{-- {{ dd($medicines) }} --}}

<div class="row">
    <div class="col-md-8">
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
                                    <a href="#" class="btn btn-light-primary font-weight-bolder py-2 font-size-sm">+ Cart</a>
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
    <div class="col-md-4">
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
            <div class="card-body pt-2">
                <!--begin::Item-->
                <div class="d-flex mb-8">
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
                </div>
                <!--end::Item-->

            </div>
            <!--end::Body-->
        </div>
    </div>
</div>
@endsection
