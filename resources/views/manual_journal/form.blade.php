@extends('layouts.admin')

@section('title', 'Manual Journal Form')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('manualJournals.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Manual Journal Entry Form</span>
    </li>
@endsection

@section('content')
    @livewire('manual-journals.form')
@endsection