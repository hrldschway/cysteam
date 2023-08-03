@extends('layouts.admin')

@section('title', 'Network Flow Operation')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('network-flow-operations.nfo-index')
@endsection
