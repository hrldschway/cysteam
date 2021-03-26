@extends('layouts.admin')

@section('title', 'Collect')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collections.index') }}" class="text-primary">Collections</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('collections.payments', $collection->id) }}" class="text-primary">
            Payments
        </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Payment</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Collect</h3>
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
                    <label for="balance" class="col-md-4 col-form-label text-md-right">Outstanding Balance:</label>
                    <span class="col-md-6 col-form-label">
                        @php
                            switch($collection->collect_type)
                            {
                                case "App\Models\Cart":
                                    $debt = $collection->collect->total_sales - $collection->payments->sum('amount');
                                    echo money($debt, 'PHP');
                                    break;
                                case "App\Models\Debt":
                                    $debt = $collection->collect->amount_due - $collection->payments->sum('amount');
                                    echo money($debt, 'PHP');
                                    break;
                            }
                        @endphp
                    </span>
                </div>
                {{-- Outstanding Balance --}}
                
                <form method="POST" action="{{ route('payments.store', $collection) }}">
                    @csrf
                    @include('payment._form')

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
