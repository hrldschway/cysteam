@extends('layouts.admin')

@section('title', 'Loan Collection Details')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
@livewire('lending-dashboard.loan-collection-details')
@endsection
