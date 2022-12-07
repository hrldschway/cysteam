@extends('layouts.admin')

@section('title', 'Collateral Type')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')

@livewire('collateral-type.index')

@endsection
