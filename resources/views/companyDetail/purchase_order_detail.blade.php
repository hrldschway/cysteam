@extends('layouts.admin')

@section('title', 'Company Details')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('company-details.purchase-order-details')
@endsection