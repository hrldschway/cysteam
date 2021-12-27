@extends('layouts.admin')

@section('title', 'Create Table')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    @livewire('tables.index')
@endsection
