@extends('layouts.admin')

@section('title', 'Salesman Sales')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <span class="text-muted">Overview</span>
</li>
@endsection

@section('showDateFilter', true)

@section('content')
    @livewire('reports.sales-by-salesperson', [
            'filter' => request()->filter, 
            'startDateRange' => request()->start, 
            'endDateRange' => request()->end
        ]);
@endsection
