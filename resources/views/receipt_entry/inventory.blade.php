@extends('layouts.admin')

@section('title', 'Add Inventory')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('receiptEntries.index') }}" class="text-primary">Receipt Entries</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('receiptEntries.receiptEntry', [$receiptEntry->purchaseOrderItem->purchaseOrder->id]) }}" class="text-primary">Receipt Entry Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Inventory</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Create Inventory</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('inventories.store') }}">
                    @csrf
                    @include('receipt_entry._form')

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Add
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
