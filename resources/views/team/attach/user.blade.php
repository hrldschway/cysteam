@extends('layouts.admin')

@section('title', 'Attach User')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('teams.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('teams.show', $team->id) }}" class="text-primary">
            User Details
        </a>
    </li>
    <li class="ml-2">
        <a class="text-muted">Attach User</a>
    </li>
@endsection

@section('content')
    <x-attach-form :items="$users" :parentModel="$team" :modelName="'User'" :attachMode="'multiple'" 
        :routeName="'teams.attachUserStore'" :routeParameters="$team->id"/>
@endsection
