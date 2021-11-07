@extends('layouts.admin')

@section('title', 'Show Expense Category')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('endingInventories.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Ending Inventory Details</a>
    </li>
@endsection

@section('content')
<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Ending Inventory Details
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            @can('ending_inventories_edit')
                <a href="{{ route('endingInventories.edit', $endingInventory->id) }}" class="btn btn-primary font-weight-bolder m-2">
                    <i class="icon-xl la la-pencil" text-success mr-5></i> 
                </a> 
            @endcan

            @can('ending_inventories_delete')
                <form class="d-inline" action="{{ route('endingInventories.destroy', $endingInventory->id)}}" method="post">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger font-weight-bolder m-2"
                        type="submit">
                        <i class="icon-xl la la-trash"></i>
                    </button>
                </form>
            @endcan
            <!--end::Button-->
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
                                    <span class="text-muted">Requested By</span>
                                </td>
                                <td>
                                    @if($endingInventory->user)
                                        <a href="{{ route('users.show', $endingInventory->user->id) }}">
                                            {{ $endingInventory->user->name }}
                                        </a>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Requested Date</span>
                                </td>
                                <td>
                                    {{ Carbon\Carbon::parse($endingInventory->requested_at)->format('F j, Y') }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Description</span>
                                </td>
                                <td>
                                    {{ $endingInventory->description }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">State</span>
                                </td>
                                <td>
                                    @if($endingInventory->is_completed)
                                        {{ App\Enums\EndingInventoryState::COMPLETED() }}
                                    @else
                                        {{ App\Enums\EndingInventoryState::PENDING() }}
                                    @endif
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

@livewire('ending-inventories.items', ['endingInventoryId' => $endingInventory->id], key('ending-inventory-' . auth()->user()->id))
@endsection
