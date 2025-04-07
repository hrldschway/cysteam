@extends('layouts.admin')

@section('title', 'Pending Charges')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">
            Overview
        </span>
    </li>
@endsection

@section('content')
    @livewire('loans.pending-charges.index')
@endsection
