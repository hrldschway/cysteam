@extends('layouts.admin')

@section('title', 'Add Attach Label')

@section('content')

<x-attach-form :items="$labels" :parentModel="$medicine" :modelName="'Label'" :attachMode="'multiple'" :routeName="'medicines.attachLabelStore'" :routeParameters="$medicine->id"/>

@endsection
