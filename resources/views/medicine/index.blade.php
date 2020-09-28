@extends('layouts.admin')

@section('title', 'Medicines')

@section('content')
<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Medicine
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('medicines.create') }}" class="btn btn-primary font-weight-bolder">
                <i class="icon-xl la la-plus" text-success mr-5></i> New Record
            </a>
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search for..."/>
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="button">Search</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Generic Name</th>
                                <th>Effects</th>
                                <th>Prescribed</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($medicines as $medicine)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">{{ strToUpper(substr($medicine->name, 0, 3)) }}</div>
                                            </div>
                                            <div class="ml-3">
                                                <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                    {{ $medicine->name }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="ml-3">
                                             <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $medicine->generic_name }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="ml-3">
                                             <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $medicine->effects  }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="ml-3">
                                             <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                             @if ($medicine->is_prescribed == 0)
                                                 Not Prescribed
                                             @else
                                                  Prescribed
                                             @endif
                                            </span>
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('medicines.show', $medicine->id) }}" class="btn btn-sm btn-clean btn-icon"> 
                                            <i class="la la-eye"></i>
                                        </a>
                                        <a href="{{ route('medicines.edit', $medicine->id) }}" class="btn btn-sm btn-clean btn-icon" title="Edit details"> 
                                            <i class="la la-edit"></i> 
                                        </a>
                                    
                                        <form class="d-inline" action="{{ route('medicines.destroy', $medicine->id)}}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-clean btn-icon"
                                                type="submit">
                                                <i class="la la-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->
@endsection