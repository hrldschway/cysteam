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
          <div class="card-toolbar d-flex justify-content-end w-100 mb-3">
              <div>
                <a href="{{ route('badOrders.badOrderPrint', $badOrder->id) }}" class="btn btn-primary  mr-5">
                    <span class="navi-icon">
                        <i class="la la-print"></i>
                    </span>
                    <span class="navi-text">Print</span>
                </a>
              </div>
              <div>
                    @if (!$badOrder->is_submitted && $badOrder->amount > 0)
                        <a href="{{ route('badOrders.submit', $badOrder->id) }}" class="btn btn-primary btn-submit-bad-order">
                            <i class="icon-xl la la-send" text-success mr-5></i> Submit
                        </a>
                    @elseif ($badOrder->is_submitted && $badOrder->amount > 0)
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
                        Bad Order Details
                      </h3>
                  </div>
                  <div class="card-toolbar">
                      @if (!$badOrder->is_submitted)
                          <a href="{{ route('badOrders.edit', $badOrder->id) }}" class="btn btn-primary font-weight-bolder">
                              <i class="icon-xl la la-pencil" text-success mr-5></i>
                          </a>

                          @if ($totalBadOrderItems < 1)
                            <form class="d-inline" action="{{ route('badOrders.destroy', $badOrder->id)}}" method="post">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger font-weight-bolder m-2 btn-delete-bad-order" type="submit">
                                    <i class="icon-xl la la-trash"></i>
                                </button>
                            </form>
                          @endif
                      @endif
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
                                              <a href="{{ route('customers.show', $badOrder->customer->id) }}">
                                                  {{ $badOrder->customer->name }}
                                              </a>
                                          </td>
                                      </tr>

                                      <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Reference Number</span>
                                        </td>
                                        <td>
                                            {{ $badOrder->reference_number }}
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

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-submit-bad-order').on('click', function(e) {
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
                        location.href = $('.btn-submit-bad-order').attr('href');
                    }
                });
            });
        });
    </script>

    <script>
      $(document).ready(function(e) {
          $('.btn-delete-bad-order').on('click', function(e) {
              var form =  $(this).closest("form");
              e.preventDefault();
              Swal.fire({
                  title: "Are you sure?",
                  text: "Delete Bad Order.",
                  icon: "warning",
                  showCancelButton: true,
                  confirmButtonText: "Yes",
                  cancelButtonText: "Cancel",
                  reverseButtons: true
              }).then(function(result) {
                  if (result.value) {
                      form.submit();
                  }
              });
          });
      });
    </script>
@endpush
