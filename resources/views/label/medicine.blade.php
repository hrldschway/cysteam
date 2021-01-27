@extends('layouts.admin')

@section('title', 'Attach Item to Label')

@section('content')

<x-attach-form :items="$items" :parentModel="$label" :modelName="'Item'" :attachMode="'multiple'" :routeName="'labels.attachItemStore'" :routeParameters="$label->id"/>

@endsection
