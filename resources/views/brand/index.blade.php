@extends('layouts.admin')

@section('title', 'Create Brand')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')

@livewire('brands.index')

@endsection
