@extends('layouts.admin')

@section('title', 'Attach Role')

@section('content')

<x-attach-form 
    :items="$roles" 
    :parentModel="$user" 
    :modelName="'Role'" 
    :attachMode="'single'"
    :routeName="'users.attachRoleStore'" 
    :routeParameters="$user->id"/>

@endsection
