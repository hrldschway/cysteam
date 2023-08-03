@extends('layouts.admin')

@section('title', 'Manual Journal Update')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('manualJournals.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Manual Journal Entry Update</span>
    </li>
@endsection

@section('content')
    @livewire('manual-journals.form', ['manualJournalId' => $manualJournal->id])
@endsection
