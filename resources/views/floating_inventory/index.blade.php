@extends('layouts.admin')

@section('title', 'Floating Inventories')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection
@section('showDateFilter', true)

@section('content')

    @livewire('floating-inventories.index')

@endsection


