@extends('layouts.admin')

@section('title', 'Floating Inventories')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Floating Inventories</a>
    </li>
@endsection

@section('content')

    @livewire('floating-inventories.index')

@endsection


