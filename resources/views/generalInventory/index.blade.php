@extends('layouts.admin')

@section('title', 'General Inventories')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">General Inventories</a>
    </li>
@endsection

@section('content')
    @livewire('general-inventories.index')
@endsection
