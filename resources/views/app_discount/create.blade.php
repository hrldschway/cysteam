@extends('layouts.admin')

@section('title', 'Add App Discount')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('appDiscounts.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create App Discount</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Create App Discount</h3>
            </div>

            <div class="card-body">
                <form class="form-app-discount-create" method="POST" action="{{ route('appDiscounts.store') }}">
                    @csrf
                    @include('app_discount._form')

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary btn-app-discount-create">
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

@push('scripts')
    <script>
        $('.form-app-discount-create').on('submit', function() {
            $('.btn-app-discount-create').attr('disabled', 'true');
        })
    </script>
@endpush