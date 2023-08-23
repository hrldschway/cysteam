@extends('layouts.admin')

@section('title', 'Create Category')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('category.index')
@endsection
