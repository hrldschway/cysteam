@extends('layouts.admin')

@section('title', 'Add Attach Label')

@section('content')

<x-attach-form :items="$labels" :parentModel="$item" :modelName="'Label'" :attachMode="'multiple'" :routeName="'items.attachLabelStore'" :routeParameters="$item->id"/>

@endsection
