@extends('layouts.admin')

@section('title', 'Create Manufacturer')

@section('content')

{{-- Items Table --}}
<x-items-table :items="$manufacturers" :modelName="'Manufacturer'" :columns="['name']" :header="['routeText' => 'Create Manufacturer']"/>
{{-- Items Table --}}

@endsection
