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
