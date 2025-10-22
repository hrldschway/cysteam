@extends('layouts.admin')

@section('title', 'Deleted Items')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('item.deleted-items')
@endsection
