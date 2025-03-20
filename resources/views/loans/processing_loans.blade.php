@extends('layouts.admin')

@section('title', 'Processing Loans')

@section('showDateFilterOnly', true)

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-muted">
            Dashboard
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">
            Processing Loans
        </span>
    </li>
@endsection

@section('content')
    @livewire('loans.processing-loans', ['start' => $start, 'end' => $end])
@endsection
