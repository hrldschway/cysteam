@extends('layouts.admin_noside')

@section('title', 'Supplier Item Placement')

@section('showDateFilter', true)

@section('content')
    @livewire('supplier.item-placement', ['supplierId' => $supplierId])
@endsection