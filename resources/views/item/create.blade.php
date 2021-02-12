@extends('layouts.admin')

@section('title', 'Add Item')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Add Item</div>

            <div class="card-body">
                <form method="POST" action="{{ route('items.store', ['from' => request()->from, 'warehouseId' => request()->warehouseId]) }}">
                    @csrf
                    @include('item._form')

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Create
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
