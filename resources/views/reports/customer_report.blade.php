@extends('layouts.admin')

@section('title', 'Customer Report')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="">Overview</a>
</li>
@endsection
@section('showDateFilter', true)

@section('content')
    @livewire('reports.customer-report')
@endsection
