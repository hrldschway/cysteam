@extends('layouts.admin_noside')

@section('title', 'Supplier Total Customers Placement')

@section('content')
    @livewire('supplier.total-customers-placement', [
            'supplierId' => $supplierId, 
            'itemId' => $item->id
        ])
@endsection