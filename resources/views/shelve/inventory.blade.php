@extends('layouts.admin')

@section('title', 'Attach Inventory')

@section('content')

<x-attach-form :items="$inventories" :parentModel="$shelve" :modelName="'Inventory'" :routeName="'shelves.attachInventoryStore'" :routeParameters="$shelve->id"/>

@endsection
