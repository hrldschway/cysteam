@extends('layouts.admin')

@section('title', 'Wallet')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')

@livewire('wallet.index')

@endsection