@extends('layouts.admin')

@section('title', 'Collect')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('payables.index') }}" class="text-primary">Payable</a>
    </li>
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
                    @if ($payable->partner_type == 'App\Models\Vendor')
                    <a href="{{ route('vendors.show', $payable->partner_id) }}" class="col-md-4 col-form-label">
                    @elseif ($payable->partner_type == 'App\Models\Supplier')
                    <a href="{{ route('suppliers.show', $payable->partner_id) }}" class="col-md-4 col-form-label">
                    @endif
                       {{ $payable->partner->name }}
                    </a>
                </div>
                {{-- Partner --}}

                {{-- Transaction --}}
                <div class="form-group row">
                    <label for="" class="col-md-4 col-form-label text-md-right">Transaction:</label>
                    @if ($payableTransaction->source_type == 'App\Models\PurchaseOrder')
                        <a href="{{ route('purchaseOrders.show', $payableTransaction->source_id) }}" class="col-md-4 col-form-label">
                    @elseif ($payableTransaction->source_type == 'App\Models\Expense')
                        <a href="{{ route('expenses.show', $payableTransaction->source_id) }}" class="col-md-4 col-form-label">
                    @else
                        <a href="#" class="col-md-4 col-form-label">
                    @endif
                        {{ $payableTransaction->transaction_type }}
                     </a>
                </div>
                {{-- Transaction --}}
                
                <form method="POST" action="{{ route('disbursements.store', [$payable->id, $payableTransaction->id]) }}">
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
