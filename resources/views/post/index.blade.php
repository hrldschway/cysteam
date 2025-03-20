@extends('layouts.admin')

@section('title', 'Posts')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('posts.index')
@endsection
