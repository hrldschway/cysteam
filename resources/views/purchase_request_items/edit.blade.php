@extends('layouts.admin')

@section('title', 'Edit Purchase Request Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseRequests.index') }}" class="text-primary">Purchase Requests</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseRequests.show', $purchaseRequest->id) }}" class="text-primary">Purchase Request Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Purchase Request Item</a>
    </li>
@endsection

@section('content')
    @livewire('purchase-request-items.form', [
        'purchaseRequestId' => $purchaseRequest->id,
        'purchaseRequestItemId' => $purchaseRequestItem->id], 
        key('purchase-request-' . $purchaseRequest->id))
@endsection
