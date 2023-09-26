@extends('layouts.admin')

@section('title', 'Supplier Item Sales')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('showDateFilter', true)

@section('content')
    @livewire('reports.supplier-item-sales')
@endsection