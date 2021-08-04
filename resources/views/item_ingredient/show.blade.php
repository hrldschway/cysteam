@extends('layouts.admin')

@section('title', 'Show Expense')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('itemIngredients.index') }}" class="text-primary">Item Ingredients</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Item Ingredient Details</a>
    </li>
@endsection

@section('content')<!--begin::Card-->
<div class="card card-custom mb-10 row">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Item Ingredient Details
            </h3>
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Item</span>
                                </td>
                                <td>
                                    <a href="{{ route('items.show', $item->id) }}">{{ $item->name }}</a> 
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->

@livewire('item-ingredients.show', ['itemId' => $item->id])

@endsection