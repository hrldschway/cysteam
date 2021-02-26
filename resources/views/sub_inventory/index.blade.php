@extends('layouts.admin')

@section('title', 'Create Subinventory')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Sub Inventories</a>
    </li>
@endsection

@section('content')

    @livewire('sub-inventories.index')

@endsection
