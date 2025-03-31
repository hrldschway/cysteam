@extends('layouts.admin')

@section('title', 'Loan Disbursements')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">
            Overview
        </span>
    </li>
@endsection

@section('content')
    @livewire('loan-disbursements.index')
@endsection
