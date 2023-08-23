@extends('layouts.admin')

@section('title', 'Unsync Receipts from CYSTEAM APP')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('receipts.index') }}">
            Receipts
        </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">
            Unsync
        </a>
    </li>
@endsection

@section('content')
    @livewire('receipt.unsync', key('unsync-receipts'))
@endsection
