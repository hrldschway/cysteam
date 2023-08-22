@extends('layouts.admin')

@section('title', 'Receipts')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('receipts.unsync') }}">
            Unsync
        </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">
            Receipts
        </a>
    </li>
@endsection

@section('content')
    @livewire('receipt.index')
@endsection
