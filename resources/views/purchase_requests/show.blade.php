@extends('layouts.admin')

@section('title', 'Show Purchase Request')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseRequests.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Purchase Request Details</span>
    </li>
@endsection

@section('content')
    <div class="col-md-12 d-flex px-0">
        <div class="col-md-8 pr-4 pl-0">
            @livewire('purchase-requests.details', ['purchaseRequestId' => $purchaseRequest->id], key(now()))
        </div>
        <div class="col-md-4 pr-0 pl-4">
            @livewire('comments.index', ['modelId' => $purchaseRequest->id, 'modelType' => get_class($purchaseRequest)])
        </div>
    </div>
    @livewire('purchase-request-items.index' , ['purchaseRequestId' => $purchaseRequest->id])
@endsection
