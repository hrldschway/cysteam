@extends('layouts.admin')

@section('title', 'Manufacturers')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
@livewire('manufacturer.index')
@endsection
