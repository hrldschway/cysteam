@extends('layouts.admin')

@section('title', 'Create Agency Project')

@section('content')
{{-- Items Table --}}
<x-items-table :items="$agencyProjects" :modelName="'AgencyProject'" :relatedModels="['agency']" :columns="['agency:name', 'name', 'contact_person', 'contact_number', 'estimated_budget', 'mode_of_payment', 'state', 'due_date']"/>
{{-- Items Table --}}
@endsection
