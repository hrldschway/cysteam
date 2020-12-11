@extends('layouts.admin')

@section('title', 'Attach Manufacturer')

@section('content')

<x-attach-form :items="$manufacturers" :attachMode="'multiple'" :parentModel="$medicine" :modelName="'Manufacturer'" :routeName="'medicines.attachManufacturerStore'" :routeParameters="$medicine->id"/>

@endsection
