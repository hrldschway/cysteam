@extends('layouts.admin')

@section('title', 'Show Employee Shift Holiday')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('cashAdvances.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Cash Advance Details</a>
    </li>
@endsection

@section('content')
    @livewire('cash-advances.show', ['cashAdvanceId' => $cashAdvance->id], key('cash-advances-{{ $cashAdvance->id }}-details'))
@endsection
