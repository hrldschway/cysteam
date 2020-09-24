@extends('layouts.admin')

@section('title', 'Show Municipality')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Municipality Info</div>

                <div class="card-body">
                    {{-- Municipality --}}
                    <div class="form-group row">
                        <label for="name" class="col-md-3 col-form-label text-md-right">Municipality:</label>

                        <div class="col-md-6">
                            <label for="name" class="col-md-9 col-form-label text-md-left">{{ $municipality->name }}</label>
                        </div>
                    </div>
                    {{-- Municipality --}}

                    {{-- Address --}}
                    <div class="form-group row">
                        <label for="address" class="col-md-3 col-form-label text-md-right">Address:</label>

                        <div class="col-md-6">
                            <label for="address" class="col-md-9 col-form-label text-md-left">{{ $municipality->address }}</label>
                        </div>
                    </div>
                    {{-- Address --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
