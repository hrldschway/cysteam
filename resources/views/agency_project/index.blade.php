@extends('layouts.admin')

@section('title', 'Create Agency Project')

@section('content')

{{-- Projects Items Table --}}
<x-items-table 
    :items="$agencyProjects"
    :modelName="'AgencyProject'" 
    :columns="['agency:name', 'name', 'contact_person', 'contact_number', 'estimated_budget', 'mode_of_payment', 'state', 'due_date']"
    :header="['cardTitle' => 'Project']"
/>
{{-- Projects Items Table --}}

@endsection
