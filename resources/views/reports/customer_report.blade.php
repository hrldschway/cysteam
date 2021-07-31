@extends('layouts.admin')

@section('title', 'Customer Report')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="">Customer Report</a>
</li>
@endsection
@section('showDateFilter', true)

@section('content')
    @livewire('reports.customer-report')
@endsection
