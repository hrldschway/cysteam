@extends('layouts.admin')

@section('title', 'Medicines')

@section('content')
<!--begin::Advance Table Widget 3-->
<div class="card card-custom gutter-b">
    <!--begin::Header-->
    <div class="card-header border-0 py-5">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label font-weight-bolder text-dark">Medicines</span>
        </h3>
        @if($medicines->count())
            <div class="card-toolbar">
                <a href="{{ route('medicines.create') }}" class="btn btn-success font-weight-bolder font-size-sm">
                    <i class="icon-xl la la-plus" text-success mr-5></i>
                    Add Medicine
                </a>
            </div>
    </div>
    <!--end::Header-->
    <!--begin::Body-->
    <div class="card-body pt-0 pb-3">
        <!--begin::Table-->
        <div class="table-responsive">
            <table class="table table-head-custom table-head-bg table-borderless table-vertical-center">
                <thead>
                    <tr>
                        <td>Name</td>
                        <td>Generic Name</td>
                        <td>Effects</td>
                        <td>Prescribed</td>
                    </tr>
                </thead>
                <tbody>
                    @foreach($medicines as $medicine)
                    <tr>
                        <td>{{$medicine->name}}</td>
                        <td>{{$medicine->generic_name}}</td>
                        <td>{{$medicine->effects}}</td>

                        @if ($medicine->is_prescribed == 0)
                            <td>Not Prescribed</td>
                        @else
                            <td>Prescribed</td>
                        @endif

                        <td>
                            <a href="{{ route('medicines.edit', $medicine->id)}}" class="btn btn-primary">Edit</a>
                            <a href="{{ route('medicines.show', $medicine->id)}}" class="btn btn-primary">Show</a>
                            <form class="d-inline" action="{{ route('medicines.destroy', $medicine->id)}}" method="post">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="text-center">
                <h1>No Medicine</h1>
                <a class="btn btn-primary" href="{{ route('medicines.create') }}">Add Medicine</a>
            </div>
        @endif
        </div>
        <!--end::Table-->
    </div>
    <!--end::Body-->
</div>
<!--end::Advance Table Widget 3-->
@endsection