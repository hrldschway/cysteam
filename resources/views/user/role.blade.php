@extends('layouts.admin')

@section('title', 'Attach Role')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('users.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('users.show', $user->id) }}" class="text-primary">{{ $user->name }}</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Attach Role</a>
    </li>
@endsection

@section('content')

<x-attach-form 
    :items="$roles" 
    :parentModel="$user" 
    :modelName="'Role'" 
    :attachMode="'single'"
    :routeName="'users.attachRoleStore'" 
    :routeParameters="$user->id"/>

@endsection
