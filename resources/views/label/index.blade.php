@extends('layouts.admin')

@section('title', 'Create Label')

@section('content')
{{-- Items table --}}
<x-items-table :items="$labels" :modeName="'Label'" :columns="['name']"/>
{{-- Items table --}}
@endsection
