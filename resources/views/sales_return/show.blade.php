@extends('layouts.admin')

@section('title', 'Show Sales Return')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('salesReturns.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Sales Return Details</span>
    </li>
@endsection

@section('content')
    @livewire('sales-returns.sales-return-item.sales-return-items', ['salesReturnId' => $salesReturn->id])
@endsection