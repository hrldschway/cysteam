@extends('layouts.admin')

@section('title', 'Show Manual Journal')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('manualJournals.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Manual Journal Details</span>
    </li>
@endsection

@section('content')
    @livewire('manual-journals.details', ['manualJournalId' => $manualJournal->id])
    @livewire('manual-journals.manual-journal-entries.index', ['manualJournalId' => $manualJournal->id])
    @livewire('supporting-files.index', ['fileId' => $manualJournal->id, 'fileType' => get_class($manualJournal)])
@endsection