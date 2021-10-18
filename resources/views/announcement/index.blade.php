@extends('layouts.admin')

@section('title', 'Announcement')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
<h3 class="mb-5">
    Announcements
</h3>
<div class="d-flex">
    <div class="col-xl-4">
        @include('announcement.create')
    </div>
    <div class="col-xl-8">
        @livewire('announcement.index')
    </div>
</div>
@endsection


