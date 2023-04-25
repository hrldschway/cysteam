@extends('layouts.admin_noside')

@section('title', 'Supplier Item Placement')

@section('content')
    @livewire('supplier.item-placement', ['supplierId' => $supplierId])
@endsection