@extends('layouts.admin')

@section('title', 'Profit & Loss Statement Monthly Reports')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
	@livewire('accounting.profit-and-loss-statement.monthly-reports')
@endsection
