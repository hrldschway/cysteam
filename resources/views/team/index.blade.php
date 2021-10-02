@extends('layouts.admin')

@section('title', 'Create Team')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')

@livewire('team.index')

@endsection


