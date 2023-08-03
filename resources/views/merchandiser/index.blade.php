@extends('layouts.admin')

@section('title', 'Merchandisers')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    @livewire('merchandisers.index')
@endsection