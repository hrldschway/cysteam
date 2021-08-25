@extends('layouts.admin')

@section('title', 'Show Bad Order')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('badOrders.index') }}" class="text-primary">Bad Orders</a>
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
                  <div class="card-toolbar">
                      <a href="{{ route('badOrders.edit', $badOrder->id) }}" class="btn btn-primary font-weight-bolder btn-sm">
                          <i class="icon-xl la la-pencil" text-success mr-5></i>
                      </a>

                      <form class="d-inline" action="{{ route('badOrders.destroy', $badOrder->id)}}" method="post">
                          @csrf
                          @method('DELETE')
                          <button class="btn btn-danger font-weight-bolder m-2"
                              type="submit">
                              <i class="icon-xl la la-trash"></i>
                          </button>
                      </form>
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
                                              {{ $badOrder->customer->name }}
                                          </td>
                                      </tr>

                                      <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Sales Discount Amount</span>
                                        </td>
                                        <td>
                                            @money($badOrder->sales_discount_amount ?? 0, 'PHP')
                                        </td>
                                    </tr>
    
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Total Item Discount Amount</span>
                                        </td>
                                        <td>
                                            @money($badOrder->item_discount_amount ?? 0, 'PHP')
                                        </td>
                                    </tr>
    
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Estimated Total Amount</span>
                                        </td>
                                        <td>
                                            @money($badOrder->total_amount ?? 0, 'PHP')
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">No. of Item/s</span>
                                        </td>
                                        <td>
                                            {{ $totalBadOrderItems }}
                                        </td>
                                    </tr>

                                      <tr>
                                          <td style="width: 25%;">
                                              <span class="text-muted"> Date </span>
                                          </td>
                                          <td>
                                              {{ Carbon\Carbon::parse($badOrder->date)->format('F j, Y') }}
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

  @livewire('bad-orders.bad-order-items.bad-order-items', ['badOrderId' => $badOrder->id])
@endsection
