@extends('layouts.admin')

@section('title', 'Attach Manufacturer')

@section('content')

<x-attach-form :items="$manufacturers" :attachMode="'multiple'" :parentModel="$item" :modelName="'Manufacturer'" :routeName="'items.attachManufacturerStore'" :routeParameters="$item->id"/>

@endsection
