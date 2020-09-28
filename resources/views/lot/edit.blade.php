@extends('layouts.admin')

@section('title', 'Edit Lot')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Lot</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('lots.update', $lot->id) }}">
                        @csrf
                        @method('PUT')
                        @include('lotr._form')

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
</div>
@endsection
