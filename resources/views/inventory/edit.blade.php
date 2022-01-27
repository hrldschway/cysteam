@extends('layouts.admin')

@section('title', 'Edit Inventory')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.show', $inventory->id) }}" class="text-primary">
            Inventory Details
        </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Inventory</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Inventory</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('inventories.update', $inventory->id) }}">
                        @csrf
                        @method('PUT')
                        @include('inventory._form')

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    Update
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
         var arrows;
         arrows = {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
        $(function(){
            $('.datepicker-inventory').datepicker({
                todayHighlight: true,
                orientation: "top left",
                templates: arrows
            });
        })
    </script>
@endpush