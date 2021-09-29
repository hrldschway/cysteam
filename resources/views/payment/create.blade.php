@extends('layouts.admin')

@section('title', 'Collect')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collections.index') }}" class="text-primary">Overview</a>
    </li>
    {{-- <li class="breadcrumb-item">
        <a href="{{ route('collections.payments', $collection->id) }}" class="text-primary">
            Payments
        </a>
    </li> --}}
    <li class="breadcrumb-item">
        <a class="text-muted">Create Payment</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Make Payment</h3>
            </div>
            
            <div class="card-body">
                {{-- Customer --}}
                <div class="form-group row">
                    <label for="name" class="col-md-4 col-form-label text-md-right">Customer:</label>
                    <a href="{{ route('customers.show', $collection->customer->id) }}" class="col-md-4 col-form-label">
                        @if (!$collection->customer->company)
                            {{ $collection->customer->personnel_name }}
                        @else
                            {{ $collection->customer->company }}
                        @endif
                    </a>
                </div>
                {{-- Customer --}}

                {{-- Outstanding Balance --}}
                <div class="form-group row">
                    <label for="balance" class="col-md-4 col-form-label text-md-right">Balance:</label>
                    <span class="col-md-6 col-form-label">
                        @money($collectionTransaction->balance ?? 0, 'PHP')
                    </span>
                </div>
                {{-- Outstanding Balance --}}
                
                <form class="form-app-create" method="POST" action="{{ route('payments.store', [$collection, $collectionTransaction]) }}">
                    @csrf
                    @include('payment._form')

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button name="redirectTo" value="paymentReceipt" type="submit" class="btn btn-primary mr-3">
                                Create and redirect to Receipt
                            </button>

                            <button name="redirectTo" value="soa" type="submit" class="btn btn-primary btn-app-create">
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
