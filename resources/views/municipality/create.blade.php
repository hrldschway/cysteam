@extends('layouts.admin')

@section('title', 'Add Municipality')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-custom gutter-b example example-compact">
            <div class="card-header">
                <h3 class="card-title"> Add Municipality </h3>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('municipalities.store', ['from' => request()->from]) }}">
                    @csrf
                    @include('municipality._form')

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
