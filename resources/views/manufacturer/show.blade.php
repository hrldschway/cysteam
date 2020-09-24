@extends('layouts.admin')

@section('title', 'Show Manufacturer')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Manufacturer Info</div>

                <div class="card-body">
                    {{-- Name --}}
                    <div class="form-group row">
                        <label for="name" class="col-md-3 col-form-label text-md-right">Name:</label>

                        <div class="col-md-6">
                            <label for="name" class="col-md-9 col-form-label text-md-left">{{ $manufacturer->name }}</label>
                        </div>
                    </div>
                    {{-- Name --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
