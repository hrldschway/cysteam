@extends('layouts.admin')

@section('title', 'Show Size')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('sizes.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Size Details</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Size Details
                        </h3>
                    </div>

                    <div class="card-toolbar">
                        <form class="d-inline" action="{{ route('sizes.destroy', $size->id)}}"
                            method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger font-weight-bolder m-2" type="submit">
                                <i class="icon-xl la la-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card-body">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-12">
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        {{-- Name --}}
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Name</span>
                                            </td>
                                            <td>
                                                {{ $size->name }}
                                            </td>
                                        </tr>
                                        {{-- Name --}}

                                        {{-- Unit of Measurement --}}
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Unit Of Measurement</span>
                                            </td>
                                            <td>
                                                {{ $size->unit_of_measurement }}
                                            </td>
                                        </tr>
                                        {{-- Unit of Measurement --}}

                                        {{-- Quantity --}}
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Quantity</span>
                                            </td>
                                            <td>
                                                {{ $size->quantity }}
                                            </td>
                                        </tr>
                                        {{-- Quantity --}}

                                        {{-- Width --}}
                                        @if($size->width)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted">Width</span>
                                                </td>
                                                <td>
                                                    {{ $size->width }}
                                                </td>
                                            </tr>
                                        @endif
                                        {{-- Width --}}

                                        {{-- Height --}}
                                        @if($size->height)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted">Height</span>
                                                </td>
                                                <td>
                                                    {{ $size->height }}
                                                </td>
                                            </tr>
                                        @endif
                                        {{-- Height --}}

                                        {{-- Length --}}
                                        @if($size->height)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted">Length</span>
                                                </td>
                                                <td>
                                                    {{ $size->height }}
                                                </td>
                                            </tr>
                                        @endif
                                        {{-- Length --}}

                                        {{-- Weight --}}
                                        @if($size->weight)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted">Weight</span>
                                                </td>
                                                <td>
                                                    {{ $size->weight }}
                                                </td>
                                            </tr>
                                        @endif
                                        {{-- Weight --}}
                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-12">
            @livewire('sizes.items', ['sizeId' => $size->id], key(now()))
        </div>
    </div>
@endsection
