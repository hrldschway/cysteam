@extends('layouts.admin')

@section('title', 'Show Bad Order')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('badOrders.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Bad Order Details</a>
    </li>
@endsection

@section('content')
  <div class="row">
      <div class="col-md-12">
          <div class="card card-custom mb-10">
              <div class="card-header flex-wrap">
                  <div class="card-title">
                      <h3 class="card-label">
                        Bad Order Details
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
                                        @if ($badOrder->cartItem->cart->trucking)
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Trucking</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('truckings.show', $badOrder->cartItem->cart->trucking->id) }}" class="navi-link">
                                                    {{ $badOrder->cartItem->cart->trucking->name }}
                                                </a>
                                            </td>
                                        @endif
                                    </tr>
                                      <tr>
                                          <td style="width: 25%;">
                                              <span class="text-muted"> Customer</span>
                                          </td>
                                          <td>
                                                {{ $badOrder->cartItem->cart->customer->name }}
                                          </td>
                                      </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Receipt Number</span>
                                            </td>
                                            <td>
                                                {{ $badOrder->cartItem->cart->reference_number}}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Item</span>
                                            </td>
                                            <td>
                                                {{ $badOrder->cartItem->item->name }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Quantity</span>
                                            </td>
                                            <td>
                                                {{ $badOrder->quantity }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Amount</span>
                                            </td>
                                            <td>
                                                @money($badOrder->amount ?? 0, 'PHP')
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Remark</span>
                                            </td>
                                            <td>
                                                {{ $badOrder->remarks }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Date </span>
                                            </td>
                                            <td>
                                                {{ Carbon\Carbon::parse($badOrder->created_at)->format('F j, Y') }}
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
@endsection