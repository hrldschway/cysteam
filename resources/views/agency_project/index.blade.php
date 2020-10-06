@extends('layouts.admin')

@section('title', 'Create Agency Project')

@section('content')
{{-- Items Table --}}
<x-items-table :items="$agencyProjects" :modelName="'AgencyProject'" :exceptColumns="['agency_id']" :relatedModels="['agency']"/>
{{-- Items Table --}}
@endsection
