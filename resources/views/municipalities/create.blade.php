@extends('layouts.admin')

@section('title', 'Add Municipality')

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!--begin::Card-->
            <div class="card card-custom gutter-b example example-compact">
                <div class="card-header">
                    <h3 class="card-title"> Add Municipality </h3>
                </div>

                <!--begin::Form-->
                <form method="POST" action="{{ route('municipalities.store') }}">
                    @csrf
                    @include('municipalities._form')

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary mr-2">Add</button>
                    </div>
                </form>
                <!--end::Form-->

            </div>
            <!--end::Card-->
        </div>
    </div>
@endsection
