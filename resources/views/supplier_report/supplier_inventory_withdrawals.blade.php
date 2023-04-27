@extends('layouts.admin_noside')

@section('title', 'Inventory Withdrawal')

@section('showDateFilter', true)

@section('content')
    @livewire('supplier.supplier-inventory-withdrawals', ['supplierId' => $supplierId])
@endsection