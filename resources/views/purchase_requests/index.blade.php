@extends('layouts.admin')

@section('title', 'Purchase Requests')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Purchase Requests</a>
    </li>
@endsection

@section('content')
    @livewire('purchase-requests.index')
@endsection
