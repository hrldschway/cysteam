@extends('layouts.admin')

@section('title', 'Customer Report')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('reports.customersReport', [
            'start' => $start,
            'end' => $end,
            'supplierId' => $supplierId,
            'salesPersonId' => $salesPersonId,
        ]) }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Customer Report Details</a>
    </li>
@endsection

@section('content')
    @livewire(
        'reports.details.customer-report-details', [
            'customerId' => $customer->id,
            'start' => $start,
            'end' => $end,
            'supplierId' => $supplierId,
            'salesPersonId' => $salesPersonId
        ], key('customter-report-details-{{ $customer->id }}'))
@endsection
