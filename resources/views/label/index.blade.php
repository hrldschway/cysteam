@extends('layouts.admin')

@section('title', 'Create Label')

@section('content')

{{-- Label Items table --}}
<x-items-table :items="$labels" :modeName="'Label'" :columns="['name']" />
{{-- Label Items table --}}

@endsection
