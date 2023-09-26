@extends('layouts.admin')

@section('title', 'Sales By Item')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('showDateFilter', true)

@section('content')
    @livewire('reports.sales-by-item')
@endsection
