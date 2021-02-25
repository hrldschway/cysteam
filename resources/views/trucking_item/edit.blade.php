@extends('layouts.admin')

@section('title', 'Adjust Trucking Item')

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!--begin::Card-->
            <div class="card card-custom gutter-b example example-compact">
                <div class="card-header">
                    <h3 class="card-title"> Adjust Trucking Item </h3>
                </div>

                <!--begin::Form-->
                <form method="POST" action="{{ route('truckingItems.update', [$trucking->id, $truckingItem->id]) }}">
                    @csrf
                    @method('PUT')
                    @include('trucking_item._form')

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary mr-2">Adjust</button>
                    </div>
                </form>
                <!--end::Form-->

            </div>
            <!--end::Card-->
        </div>
    </div>
@endsection
