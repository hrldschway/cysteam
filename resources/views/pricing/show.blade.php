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

                                    {{-- Item Discount Rate --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Item Discount Rate</span>
                                        </td>
                                        <td>
                                            @if($pricing->discount_rate)
                                                {{ $pricing->discount_rate }}%
                                            @else
                                                0%
                                            @endif
                                        </td>
                                    </tr>
                                    {{-- Item Discount Rate --}}

                                    {{-- Sales Discount Rate --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Sales Discount Rate</span>
                                        </td>
                                        <td>
                                            @if($pricing->sales_discount)
                                                {{ $pricing->sales_discount }}%
                                            @else
                                                0%
                                            @endif
                                        </td>
                                    </tr>
                                    {{-- Sales Discount Rate --}}

                                    {{-- Sales Fixed Discount --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Sales Fixed Discount</span>
                                        </td>
                                        <td>
                                            @money($pricing->fixed_discount ?? 0, 'PHP')
                                        </td>
                                    </tr>
                                    {{-- Sales Fixed Discount --}}

                                    {{-- Use Sales Discount Rate --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Use Sales Discount Rate</span>
                                        </td>
                                        <td>
                                            @if($pricing->is_percentage == 0)
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-danger" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-success" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                                </svg>
                                            @endif
                                        </td>
                                    </tr>
                                    {{-- Use Sales Discount Rate --}}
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
