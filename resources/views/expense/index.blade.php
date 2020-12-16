@extends('layouts.admin')

@section('title', 'Expenses')

@section('content')

{{-- Items Table --}}
<x-items-table 
    :items="$expenses"
    :modelName="'Expense'" 
    :columns="['user:name', 'expense_category', 'particulars', 'reference', 'payee', 'amount', 'date_expense']"/>
{{-- Items Table --}}


@endsection
