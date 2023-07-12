@extends('layouts.admin')

@section('title', 'Show Payable Voucher')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('payableVouchers.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Payable Voucher Details</span>
    </li>
@endsection

@section('content')
    @livewire('payable-vouchers.details', ['payableVoucherId' => $payableVoucher->id])
    @livewire('payable-vouchers.payable-voucher-transactions.index', ['payableVoucherId' => $payableVoucher->id])
    @livewire('supporting-files.index', ['fileId' => $payableVoucher->id, 'file' => $payableVoucher, 'fileType' => get_class($payableVoucher)])
@endsection
