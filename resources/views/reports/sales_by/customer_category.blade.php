@extends('layouts.admin')

@section('title', 'Sales by channel')

@section('content')
    <div class="subheader py-2 py-lg-6  subheader-solid " id="kt_subheader">
        <div class=" container-fluid  d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <div class="d-flex align-items-center flex-wrap mr-2"></div>
            <x-date-filter :filter="request()->filter"/>
        </div>
    </div>

    @livewire('reports.sales-by.customer-category', key('customer-categories-report' . auth()->user()->id))
@endsection
