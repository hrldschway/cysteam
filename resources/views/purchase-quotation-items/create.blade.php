@extends('layouts.admin')

@section('title', 'Add Purchase Quotation Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseQuotations.index') }}" class="text-primary">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseQuotations.show', $purchaseQuotation->id) }}" class="text-primary">
            Purchase Quotation Details
        </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">
            Add Purchase Quotation Item
        </a>
    </li>
@endsection

@section('content')
    @livewire('purchase-quotation-items.purchase-quotation-item-form', ['purchaseQuotationId' => $purchaseQuotation->id], key('purchase-quotation-item-create-' . $purchaseQuotation->id))
@endsection
