@extends('layouts.admin')

@section('title', 'Attach Shelve')

@section('content')

<x-attach-form :items="$shelves" :parentModel="$inventory" :modelName="'Shelve'" :attachMode="'multiple'" :routeName="'inventories.attachShelveStore'" :routeParameters="$inventory->id"/>

@endsection
