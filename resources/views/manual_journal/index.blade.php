@extends('layouts.admin')

@section('title', 'Manual Journal')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    @livewire('manual-journals.index')
@endsection