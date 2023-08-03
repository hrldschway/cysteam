@extends('layouts.admin')

@section('title', 'Payable Voucher')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    @livewire('payable-vouchers.index')
@endsection


