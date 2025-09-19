@extends('layouts.admin')

@section('title', 'Cancelled Receipts')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">
            Overview
        </span>
    </li>
@endsection

@section('content')
    @livewire('receipt.cancelled-receipts')
@endsection
