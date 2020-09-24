@extends('layouts.admin')

@section('title', 'Edit Municipality')

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!--begin::Card-->
            <div class="card card-custom gutter-b example example-compact">
                <div class="card-header">
                    <h3 class="card-title"> Edit Municipality </h3>
                </div>

                <!--begin::Form-->
                <form method="POST" action="{{ route('municipalities.update', $municipality->id) }}">
                    @csrf
                    @method('PUT')
                    @include('municipalities._form')

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary mr-2">Update</button>
                    </div>
                </form>
                <!--end::Form-->

            </div>
            <!--end::Card-->
        </div>
    </div>
@endsection
