@extends('layouts.admin')

@section('title', 'Sections')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')

@livewire('section.index')

@endsection
