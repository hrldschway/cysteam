@extends('layouts.admin')

@section('title', 'Collateral')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')

@livewire('collateral.index')

@endsection
