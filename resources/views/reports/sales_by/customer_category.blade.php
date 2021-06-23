@extends('layouts.admin')

@section('title', 'Sales by channel')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="">Sales by Customer Category</a>
</li>
@endsection
{{-- @section('showDateFilter', true) --}}

@section('content')
    @livewire('reports.sales-by.customer-category', key('customer-categories-report' . auth()->user()->id))
@endsection
