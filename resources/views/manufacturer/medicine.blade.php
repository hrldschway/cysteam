@extends('layouts.admin')

@section('title', 'Attach Item')

@section('content')

<x-attach-form :items="$items" :parentModel="$manufacturer" :modelName="'Item'" :routeName="'manufacturers.attachItemStore'" :routeParameters="$manufacturer->id" :attachMode="'multiple'"/>

@endsection