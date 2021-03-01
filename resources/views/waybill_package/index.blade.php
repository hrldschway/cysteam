@extends('layouts.admin')

@section('title', 'Create Package')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Packages</a>
    </li>
@endsection

@section('content')

    @livewire('packages.index')

@endsection


