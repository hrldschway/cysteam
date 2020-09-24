@extends('layouts.admin')

@section('title', 'Show Medicine')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Medicine Info</div>

                <div class="card-body">
                    {{-- Name --}}
                    <div class="form-group row">
                        <label for="name" class="col-md-3 col-form-label text-md-right">Name:</label>

                        <div class="col-md-6">
                            <label for="name" class="col-md-9 col-form-label text-md-left">{{ $medicine->name }}</label>
                        </div>
                    </div>
                    {{-- Name --}}

                    {{-- Generic Name --}}
                    <div class="form-group row">
                        <label for="generic_name" class="col-md-3 col-form-label text-md-right">Generic Name:</label>

                        <div class="col-md-6">
                            <label for="generic_name" class="col-md-9 col-form-label text-md-left">{{ $medicine->generic_name }}</label>
                        </div>
                    </div>
                    {{-- Generic Name --}}

                    {{-- Effects --}}
                    <div class="form-group row">
                        <label for="effects" class="col-md-3 col-form-label text-md-right">Effects:</label>

                        <div class="col-md-6">
                            <label for="effects" class="col-md-9 col-form-label text-md-left">{{ $medicine->effects }}</label>
                        </div>
                    </div>
                    {{-- Effects --}}

                    {{-- Prescribed --}}
                    <div class="form-group row">
                        <label for="is_prescribed" class="col-md-3 col-form-label text-md-right">Prescribed:</label>

                        <div class="col-md-6">
                            @if ($medicine->is_prescribed == 0)
                                <label for="effects" class="col-md-9 col-form-label text-md-left">Not Prescribed</label>
                            @else
                            <label for="effects" class="col-md-9 col-form-label text-md-left">Prescribed</label>
                            @endif
                        </div>
                    </div>
                    {{-- Prescribed --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
