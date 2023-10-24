@extends('layouts.admin')

@section('title', 'Purchase Quotations')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">
            Overview
        </span>
    </li>
@endsection

@section('content')
    @livewire('purchase-quotations.index')
@endsection
