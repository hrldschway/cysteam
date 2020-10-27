@extends('layouts.admin')

@section('title', 'Create Expense Category')

@section('content')

{{-- Label Items table --}}
<x-items-table :items="$expenseCategories" :modelName="'ExpenseCategory'" :columns="['title']" />
{{-- Label Items table --}}

@endsection
