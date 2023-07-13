@extends('layouts.admin_noside')

@section('title', 'Sales by Item')

@section('content')
    @livewire('supplier.sales-by-item.index', ['supplierId' => $supplierId])
@endsection