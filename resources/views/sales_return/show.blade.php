@extends('layouts.admin')

@section('title', 'Show Sales Return')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('salesReturns.index') }}" class="text-primary">Sales Returns</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Sales Return Details</a>
    </li>
@endsection

@section('content')
  <div class="row">
      <div class="col-md-12">
        <div class="card-toolbar d-flex justify-content-end w-100 mb-3">
            <div>
                <a href="{{ route('salesReturns.salesReturnPrint', $salesReturn->id) }}" class="btn btn-primary  mr-5">
                    <span class="navi-icon">
                        <i class="la la-print"></i>
                    </span>
                    <span class="navi-text">Print</span>
                </a>
              </div>
            <div>
                  @if (!$salesReturn->is_submitted && $salesReturn->amount > 0)
                      <a href="{{ route('salesReturns.submit', $salesReturn->id) }}" class="btn btn-primary btn-submit-sales-return">
                          <i class="icon-xl la la-send" text-success mr-5></i> Submit
                      </a>
                  @elseif ($salesReturn->is_submitted && $salesReturn->amount > 0)
                      <button class="btn btn-light" disabled>
                          Submitted
                      </button>
                  @endif
            </div>
        </div>
          <div class="card card-custom mb-10">
              <div class="card-header flex-wrap">
                  <div class="card-title">
                      <h3 class="card-label">
                        Sales Return Details
                      </h3>
                  </div>
              </div>

              <div class="card-body">
                  <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                      <div class="row">
                          <div class="col-sm-12">
                              <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                  <tbody>
                                      <tr>
                                          <td style="width: 25%;">
                                              <span class="text-muted"> Customer</span>
                                          </td>
                                          <td>
                                              <a href="{{ route('customers.show', $salesReturn->customer->id) }}">
                                                  {{ $salesReturn->customer->name }}
                                              </a>
                                          </td>
                                      </tr>

                                      <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Reference Number</span>
                                        </td>
                                        <td>
                                            {{ $salesReturn->reference_number }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Amount</span>
                                        </td>
                                        <td>
                                            @money($salesReturn->total_amount ?? 0, 'PHP')
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Date </span>
                                        </td>
                                        <td>
                                            {{ Carbon\Carbon::parse($salesReturn->date_at)->format('F j, Y') }}
                                        </td>
                                    </tr>
                                  </tbody>
                              </table>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
  @livewire('sales-returns.sales-return-item.sales-return-items', ['salesReturnId' => $salesReturn->id])
@endsection

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-submit-sales-return').on('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to edit and delete this after it's submitted.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    reverseButtons: true
                }).then(function(result) {
                    if (result.value) {
                        location.href = $('.btn-submit-sales-return').attr('href');
                    }
                });
            });
        });
    </script>
@endpush