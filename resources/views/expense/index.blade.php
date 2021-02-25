@extends('layouts.admin')

@section('title', 'Expenses')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Expenses</a>
    </li>
@endsection

@section('content')

{{-- Items Table --}}
<x-items-table 
    :items="$expenses"
    :modelName="'Expense'" 
    :columns="['user:name', 'expense_category', 'particulars', 'reference', 'payee', 'amount', 'date_expense']"/>
{{-- Items Table --}}


@endsection
