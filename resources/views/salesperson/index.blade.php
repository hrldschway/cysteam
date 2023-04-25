@extends('layouts.admin')

@section('title', 'Salespersons')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')

	{{-- {{ dd($salesPerSalespersonLast4Months) }} --}}

	@include('salesperson.details.sales_per_salesperson')

    @livewire('salespersons.index')

@endsection