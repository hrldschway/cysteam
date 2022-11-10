@extends('layouts.admin')

@section('title', 'Create Purchase Quotation')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseQuotations.index') }}" class="text-primary">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">
            Create Purchase Quotation
        </a>
    </li>
@endsection

@section('content')
    @livewire('purchase-quotations.purchase-quotation-form', key('purchase-quotation-create'))
@endsection
