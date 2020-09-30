@extends('layouts.admin')

@section('title', 'Add Purchase Order Item')

@section('content')
    <script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>


    <div class="row">
        <div class="col-md-12">
            <!--begin::Card-->
            <div class="card card-custom gutter-b example example-compact">
                <div class="card-header">
                    <h3 class="card-title"> Add Purchase Order Item </h3>
                </div>

                <!--begin::Form-->
                <form method="POST" action="{{ route('purchaseOrderItems.store', $purchaseOrder->id) }}">
                    @csrf

                    @include('purchaseOrderItem._form')

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary mr-2d">Add</button>
                    </div>
                </form>
                <!--end::Form-->

            </div>
            <!--end::Card-->
        </div>
    </div>
@endsection
