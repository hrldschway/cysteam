@extends('layouts.admin')

@section('title', 'Show Pricing')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('pricings.index') }}" class="text-primary">Pricings</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Pricing Details</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Pricing Details
                    </h3>
                </div>

                <div class="card-toolbar">
                    <a href="{{ route('pricings.edit', $pricing->id) }}"
                        class="btn btn-primary font-weight-bolder m-2">
                        <i class="icon-xl la la-pencil" text-success mr-5></i>
                    </a>

                    <form class="d-inline" action="{{ route('pricings.destroy', $pricing->id)}}"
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
                                            <span class="text-muted"> Name</span>
                                        </td>
                                        <td>
                                            {{ $pricing->name }}
                                        </td>
                                    </tr>
                                    {{-- Name --}}

                                    {{-- Description --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Description</span>
                                        </td>
                                        <td>
                                            {{ $pricing->description }}
                                        </td>
                                    </tr>
                                    {{-- Description --}}

                                    {{-- Discount Rate --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Discount Rate</span>
                                        </td>
                                        <td>
                                            @if($pricing->discount_rate)
                                                {{ $pricing->discount_rate }}%
                                            @else
                                                0%
                                            @endif
                                        </td>
                                    </tr>
                                    {{-- Discount Rate --}}
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@livewire('pricings.pricing-items', ['pricingId' => $pricing->id], key('pricing-items-' . $pricing->id))

@endsection
