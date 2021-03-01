@extends('layouts.admin')

@section('title', 'Inventories')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Inventories</a>
    </li>
@endsection

@section('content')

    @livewire('inventories.index')

@endsection


