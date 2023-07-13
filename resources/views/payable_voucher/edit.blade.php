@extends('layouts.admin')

@section('title', 'Payable Voucher Form')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('payableVouchers.index') }}" class="text-muted">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">
            Payable Voucher Form
        </span>
    </li>
@endsection

@section('content')
    @livewire('payable-vouchers.form', ['payableVoucherId' => $payableVoucher->id], key('payable-voucher-' . $payableVoucher->id))
@endsection
