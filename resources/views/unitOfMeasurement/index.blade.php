@extends('layouts.admin')

@section('title', 'Unit Of Measurements')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Unit of Measurements</a>
    </li>
@endsection

@section('content')
    @livewire('unit-of-measurements.index')
@endsection
