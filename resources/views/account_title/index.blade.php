@extends('layouts.admin')

@section('title', 'Account Title')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('content')

@livewire('account-title.index')

@endsection
