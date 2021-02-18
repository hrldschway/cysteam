@extends('layouts.admin')

@section('title', 'Create Shelve')

@section('content')
{{-- Items Table --}}
<x-items-table :items="$shelves" :modelName="'Shelve'" :columns="['name']" :header="['routeText' => 'Create Shelve']"/>
{{-- Items Table --}}
@endsection


