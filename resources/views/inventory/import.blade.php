@extends('layouts.admin')

@section('title', 'Import Inventories')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Import Inventories</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Import Items</div>

            <div class="card-body">
                <form class="form-app-create" method="POST" action="{{ route('inventories.import') }}" enctype="multipart/form-data">
                    @csrf

                    @foreach($errors->all() as $error)
                        <div class="text-center">
                            <div class="alert alert-danger" role="alert">
                                {{ $error }}
                            </div>
                        </div>
                    @endforeach

                    {{-- Excel file --}}
                    <div class="form-group row">
                        <label for="file" class="col-md-4 col-form-label text-md-right">Upload File:</label>

                        <div class="col-md-6">
                            <input id="file" type="file" class="form-control-file @error('file') is-invalid @enderror" name="file" placeholder="Import file." required>

                            @error('file')
                                <span class="invalid-feedback mr-2" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Excel file --}}

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary btn-app-create">
                                Import
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
