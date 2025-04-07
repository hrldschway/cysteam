@extends('layouts.admin')

@section('title', 'Processing Loans')

@section('showDateFilterOnly', true)

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('loans.allAmortizationSchedules') }}" class="text-muted">
            All Amortizations
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">
            Bulk Repayment
        </span>
    </li>
@endsection

@section('content')
	@livewire('loans.make-repayment')
@endsection
