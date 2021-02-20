@extends('layouts.admin')

@section('title', 'Add Trucking')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Add Trucking</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('truckings.store') }}">
                    @csrf
                    @include('trucking._form')

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Add
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
