@extends('layouts.admin')

@section('title', 'Item Ranking')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('showDateFilter', true)

@section('content')
    @livewire('reports.item-ranking')
@endsection