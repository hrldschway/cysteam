@extends('layouts.admin')

@section('title', 'Collect')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('payables.index') }}" class="text-primary">Payable</a>
    </li>
    {{-- <li class="breadcrumb-item">
        <a href="{{ route('collections.payments', $collection->id) }}" class="text-primary">
            Payments
        </a>
    </li> --}}
    <li class="breadcrumb-item">
        <a class="text-muted">Create Disbursement</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Create Disbursement</h3>
            </div>
            
            <div class="card-body">
                {{-- Partner --}}
                <div class="form-group row">
                    <label for="name" class="col-md-4 col-form-label text-md-right">Partner:</label>
                    <a href="#" class="col-md-4 col-form-label">
                       Partner Sample
                    </a>
                </div>
                {{-- Partner --}}

                {{-- Transaction --}}
                <div class="form-group row">
                    <label for="" class="col-md-4 col-form-label text-md-right">Transaction:</label>
                    <a href="#" class="col-md-4 col-form-label">
                        Transaction Sample
                     </a>
                </div>
                {{-- Transaction --}}
                
                <form method="POST" action="">
                    @csrf
                    @include('disbursement._form')

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Save
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
