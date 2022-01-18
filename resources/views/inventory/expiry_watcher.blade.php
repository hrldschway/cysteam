@extends('layouts.admin')

@section('title', 'Expiry Watcher')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')

    @livewire('inventories.expiry-watcher')

@endsection


