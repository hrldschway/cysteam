@extends('layouts.admin')

@section('title', 'Create Section')

@section('content')

{{-- Label Items table --}}
<x-items-table :items="$sections" :modelName="'Section'" :columns="['name']" />
{{-- Label Items table --}}

@endsection
