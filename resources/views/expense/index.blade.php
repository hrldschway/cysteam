@extends('layouts.admin')

@section('title', 'Expenses')

@section('content')

{{-- Items Table --}}
<x-items-table 
    :items="$expenses"
    :modelName="'Expense'" 
    :columns="['expenseCategory:title', 'operating_expense', 'payee', 'amount', 'date_expense']"/>
{{-- Items Table --}}

@endsection
