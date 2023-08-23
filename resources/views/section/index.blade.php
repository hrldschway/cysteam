@extends('layouts.admin')

@section('title', 'Sections')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('section.index')
@endsection
