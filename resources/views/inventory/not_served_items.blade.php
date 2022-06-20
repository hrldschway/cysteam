@extends('layouts.admin')

@section('title', 'Not Served Items')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('showDateFilter', true)

@section('content')

    @livewire('not-served-items.index')

@endsection