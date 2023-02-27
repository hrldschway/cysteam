@extends('layouts.admin')

@section('title', 'Loan Receivable Details')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
@livewire('lending-dashboard.loan-receivable-details')
@endsection
