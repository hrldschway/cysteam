@extends('layouts.admin')

@section('title', $documentType . ' Documents')

@section('breadcrumb-items')
    @if ($documentHistoryTypeRoute)
        <li class="breadcrumb-item">
            <a href="{{ $documentHistoryTypeRoute }}" class="text-primary">
                Overview
            </a>
        </li>
    @endif
    <li class="breadcrumb-item">
        <a class="text-muted">
            {{ $documentType }} Documents
        </a>
    </li>
@endsection

@section('content')
    @livewire('document-histories.document-history-index', ['documentType' => $documentType], key('document-histories-' . $documentHistory))
@endsection
