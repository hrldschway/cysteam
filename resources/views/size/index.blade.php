@extends('layouts.admin')

@section('title', 'Sizes')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    @livewire('sizes.index')
@endsection
