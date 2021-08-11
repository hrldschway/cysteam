@extends('layouts.admin')

@section('title', 'Inventory Withdrawals')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Inventory Withdrawal</a>
</li>
@endsection

@section('content')

    @livewire('inventory-withdrawals.index')

@endsection
