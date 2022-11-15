@extends('layouts.admin')

@section('title', 'Edit Purchase Quotation')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseQuotations.index') }}" class="text-primary">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">
            Edit Purchase Quotation
        </a>
    </li>
@endsection

@section('content')
    @livewire(
        'purchase-quotations.purchase-quotation-form',
        [
            'purchaseQuotationId' => $purchaseQuotation->id,
        ],
        key('purchase-quotation-edit-' . $purchaseQuotation->id),
    )
@endsection
