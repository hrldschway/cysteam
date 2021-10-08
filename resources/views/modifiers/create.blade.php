@extends('layouts.admin')

@section('title', 'Create Modifier')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('modifiers.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Modifier</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Create Modifier</h3>
                </div>
                <div class="card-body">
                    @livewire('modifiers.form');
                </div>
            </div>
        </div>
    </div>
@endsection
