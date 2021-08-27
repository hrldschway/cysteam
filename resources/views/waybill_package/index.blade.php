@extends('layouts.admin')

@section('title', 'Create Package')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')

    @livewire('packages.index')

@endsection


