@extends('layouts.admin')

@section('title', 'Create Brand')

@section('content')

{{-- Label Items table --}}
<x-items-table :items="$brands" :modeName="'Brand'" :columns="['name']" />
{{-- Label Items table --}}

@endsection
