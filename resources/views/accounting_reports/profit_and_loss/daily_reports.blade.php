@extends('layouts.admin')

@section('title', 'Profit & Loss Statement Daily Reports')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('accounting.monthlyReports') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Daily Reports</span>
    </li>
@endsection

@section('content')
	@livewire('accounting.profit-and-loss-statement.daily-reports', ['monthYear' => $monthYear])
@endsection