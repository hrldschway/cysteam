@extends('layouts.admin')

@section('title', 'Create Municipality')

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!--begin::Card-->
            <div class="card card-custom gutter-b example example-compact">
                <div class="card-header">
                    <h3 class="card-title"> Create Municipality </h3>
                </div>

                <!--begin::Form-->
                <form method="POST" action="{{ route('municipalities.store') }}">
                    @csrf
                    @include('municipalities._form')

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary mr-2">Submit</button>
                        <button type="reset" class="btn btn-secondary">Cancel</button>
                    </div>
                </form>
                <!--end::Form-->

            </div>
            <!--end::Card-->
        </div>
    </div>
@endsection
