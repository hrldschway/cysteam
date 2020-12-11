@extends('layouts.admin')

@section('title', 'Add Purchase Request Item')

@section('content')
    <script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>


    <div class="row">
        <div class="col-md-8">
            <!--begin::Card-->
            <div class="card card-custom gutter-b example example-compact">
                <div class="card-header">
                    <h3 class="card-title"> Add Purchase Request Item </h3>
                </div>

                <div class="card-body">
                    <!--begin::Form-->
                    <form method="POST" action="{{ route('purchaseRequestItems.store', $purchaseRequest->id) }}">
                        @csrf

                        @include('purchase_request_items._form')

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    Add
                                </button>
                            </div>
                        </div>
                    </form>
                    <!--end::Form-->
                </div>
            </div>
            <!--end::Card-->
        </div>
    </div>
@endsection
