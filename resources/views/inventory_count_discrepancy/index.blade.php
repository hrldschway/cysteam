@extends('layouts.admin')

@section('title', 'Inventory Count Discrepancies')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Inventory Count Discrepancies</a>
    </li>
@endsection

@section('content')
    @livewire('inventory-count-discrepancies.index', ['id' => request()->id])
@endsection
