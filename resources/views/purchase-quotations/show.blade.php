@extends('layouts.admin')

@section('title', 'Show Purchase Quotation')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseQuotations.index') }}" class="text-muted">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">
            Purchase Quotation Details
        </span>
    </li>
@endsection

@section('content')
    @livewire('purchase-quotations.purchase-quotation-items.index', ['purchaseQuotationId' => $purchaseQuotation->id], key('purchase-quotation-items-' . $purchaseQuotation->id))
@endsection
