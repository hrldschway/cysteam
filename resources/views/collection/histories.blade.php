@extends('layouts.admin')

@section('title', 'Collection')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collections.index') }}" class="text-muted">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('collections.transactions', $collection->customer->id) }}" class="text-muted">
            Transaction
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">
            Histories
        </span>
    </li>
@endsection

@section('content')
    <h1>Transaction Histories</h1>
    <div class="card-toolbar text-right m-2 offset-md-4 d-flex justify-content-end">
        <a href="{{ route('medias.show', ['customers', $collection->customer->id]) }}" class="btn btn-white no-printme m-1">
            View Documents
        </a>
    </div>

    <div class="card card-custom mb-10">

        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-sm-12">
                        <!--begin: Datatable-->
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <tbody>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">
                                            Transaction
                                        </span>
                                    </td>
                                    <td>
                                        @switch($collectionTransaction->source_type)
                                            @case('App\Models\Cart')
                                                <a href="{{ route('reports.receiptDetail', $collectionTransaction->source_id) }}"
                                                    title="View Receipts">
                                                    <span>Cart</span>
                                                    <br>
                                                    @if ($collectionTransaction->source->si_number)
                                                        <span class="text-info"> SI No.:
                                                            {{ $collectionTransaction->source->si_number }}
                                                        </span>
                                                    @elseif ($collectionTransaction->source->dr_number)
                                                        <span class="text-info"> DR No.:
                                                            {{ $collectionTransaction->source->dr_number }}
                                                        </span>
                                                    @else
                                                        <span class="text-info"> Ref No.:
                                                            {{ $collectionTransaction->source->reference_number }}
                                                        </span>
                                                    @endif
                                                </a>
                                            @break

                                            @case('App\Models\Debt')
                                                <span>Debt</span>
                                            @break

                                            @case('App\Models\AmortizationSchedule')
                                                <span>{{ $collectionTransaction->remarks }}</span>
                                            @break

                                            @case('App\Models\LoanPenalty')
                                                <span>Loan&nbsp;{{ $collectionTransaction->extra_parameter }}</span>
                                            @break

                                            @default
                                        @endswitch
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Original Amount</span>
                                    </td>
                                    <td>
                                        @money($collectionTransaction->amount ?? 0, 'PHP')
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Latest Balance</span>
                                    </td>
                                    <td>
                                        @money($collectionTransaction->balance ?? 0, 'PHP')
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Total Amount Paid</span>
                                    </td>
                                    <td>
                                        @money($totalAmountPaid ?? 0, 'PHP')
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

    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title d-flex justify-content-between">
                <h3 class="card-label">
                    Histories
                </h3>
            </div>

            @if ($collectionTransaction->balance > 0)
                <div class="card-toolbar">
                    @if ($collectionTransaction->source_type == 'App\Models\AmortizationSchedule')
                        <a href="{{ route('payments.repayment', [$collection->id, $collectionTransaction->id]) }}"
                            class="btn btn-sm btn-primary" title="Make payment">
                            <i class="la la-money-bill"></i> Make Repayment
                        </a>
                    @else
                        <a href="{{ route('payments.create', [$collection->id, $collectionTransaction->id]) }}"
                            class="btn btn-sm btn-primary" title="Make payment">
                            <i class="la la-money-bill"></i> Make payment
                        </a>
                    @endif
                </div>
            @endif
        </div>

        <div class="card-body">

            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Amount</th>
                                    <th>Payment Date</th>
                                    <th>Payment Type</th>
                                    <th class="text-center">Status</th>
                                    <th>Bank</th>
                                    <th>Check No.</th>
                                    <th>User</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($histories as $history)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @money($history->amount ?? 0, 'PHP')
                                                @if ($history->is_payment)
                                                    <button
                                                        onclick="Livewire.emit('openModal', 'modal.payment.payment-amount-details', {{ json_encode(['paymentId' => $history->source_id]) }})"
                                                        wire:key="payment-{{ $history->source_id }}-amount-details"
                                                        class="ml-1">
                                                        <i class="las la-external-link-square-alt text-primary icon-lg"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                        <td>{{ $history->payment_date }}</td>
                                        <td>{{ $history->payment_type }}</td>
                                        <td class="text-center">
                                            <span class="text-dark-75 line-height-sm d-block">
                                                {{ $history->type }}
                                            </span>
                                            @if ($history->updated_at && $history->is_cancelled)
                                                <span
                                                    class="text-light-75 line-height-sm
                                                    label label-primary label-inline font-weight-bold">
                                                    Cancelled Date: {{ $history->updated_at->format('F j, Y') }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ $history->bank }}</td>
                                        <td>{{ $history->check_number }}</td>
                                        <td>
                                            <a href="{{ route('users.show', [$history->user_id]) }}" target="_blank">
                                                {{ $history->user }}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @if (method_exists($histories, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $histories->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
