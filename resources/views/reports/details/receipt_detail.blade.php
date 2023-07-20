@extends('layouts.admin_nobread')

@section('title', "Receipt's Details")

@section('content')
    @livewire('cart.receipt-detail', ['cartId' => $cart->id, 'perPageChargeReceipt' => $perPageChargeReceipt], key('receipt-detail'))
@endsection
