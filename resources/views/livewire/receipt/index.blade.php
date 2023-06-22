<div>
    <div class="row">
        <div class="col-xl-4 pr-0">
            <div class="card card-custom gutter-b">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="font-size-h3 font-weight-bolder">Mode of Payments</span>
                        <i class="fa fa-wallet text-warning icon-2x"></i>
                    </div>
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                        <tbody>
                            @foreach ($paymentTypes as $paymentType)
                                <tr class="py-2">
                                    <th class="py-2 text-left font-weight-bold text-muted">{{ $paymentType->payment_types }}</th>
                                    <th class="py-2 text-right font-weight-bold text-dark">@money($paymentType->carts_total_sales ?? 0, 'PHP')</th>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="d-flex flex-wrap col-xl-8">
            <div class="col-xl-6">
                <div class="card card-custom  gutter-b">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="font-size-h3 font-weight-bolder">{{ $totalCustomersCount }}</div>
                                <div class="text-black-50 font-size-lg font-weight-bold">
                                    @if($totalCustomersCount > 1) Customers @else Customer @endif
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fa fa-users text-primary icon-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card card-custom  gutter-b">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="font-size-h3 font-weight-bolder">{{ $totalCartsCount }}</div>
                                <div class="text-black-50 font-size-lg font-weight-bold">
                                    @if($totalCartsCount > 1) Transactions @else Transaction @endif
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fa fa-receipt text-info icon-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card card-custom  gutter-b">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="font-size-h3 font-weight-bolder">{{ $totalEmployeesCount }}</div>
                                <div class="text-black-50 font-size-lg font-weight-bold">
                                    @if($totalEmployeesCount > 1) Employees @else Employee @endif
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fa fa-user-tie text-danger icon-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card card-custom  gutter-b">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="font-size-h3 font-weight-bolder">@money($totalSales ?? 0, 'PHP')</div>
                                <div class="text-black-50 font-size-lg font-weight-bold">
                                    Total Sales
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fa fa-money-bill-alt text-success icon-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="d-flex justify-content-end">
        <a class="btn btn-primary m-2 float-right" href="{{ route('reports.export', 
            ['receipt_type' => $selectedReceiptNumber, 'account_type' => $selectedAccountType,  'mode_of_payment' => $selectedModeOfPayment, 'start' => $startDateRange, 'end' => $endDateRange]) }}">
            <i class="icon-xl la la-download"></i> Export
        </a>
    </div>
    
    <!--begin::Card-->
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Receipts
                </h3>
            </div>
        </div>
        <div class="card-toolbar d-flex justify-content-center align-items-center col-md-12 px-0 py-5">
            <div class="col-md-12 d-flex align-items-center justify-content-center px-0">
                <div wire:ignore>
                    <div class="input-group mr-5">
                        <select
                        wire:model="selectedAccountType" name="selectedAccountType" id="selectedAccountType"
                            class="form-control searchable-select">
                            <option value="All">All</option>
                            <option value="keyAccount">Key Account</option>
                            <option value="localAccount">Local Account</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Customer Type
                                <i class="la la-filter"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <div wire:ignore>
                    <div class="input-group mr-5">
                        <select
                        wire:model="selectedReceiptNumber" name="filterReceiptNumber" id="filterReceiptNumber"
                            class="form-control searchable-select">
                            <option value="All">All</option>
                            <option value="si_number">SI Number</option>
                            <option value="dr_number">DR Number</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">SI/DR Number
                                <i class="la la-filter"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <div wire:ignore>
                    <div class="input-group mr-5">
                        <select
                        wire:model="selectedModeOfPayment" name="filterModeOfPayment" id="filterModeOfPayment"
                            class="form-control searchable-select">
                            <option value="All">All</option>
                            @foreach ($modeOfPayments as $modeOfPayment)
                                <option value="{{ $modeOfPayment }}">{{ $modeOfPayment }}</option>
                            @endforeach
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Mode Of Payment
                                <i class="la la-filter"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <div wire:ignore>
                    <a class="btn btn-sm font-weight-bold" id="kt_dashboard_daterangepicker" data-toggle="tooltip"
                        title="Select SOA daterange" data-placement="left">
                        <span class="text-muted font-size-base font-weight-bold"
                            id="kt_dashboard_daterangepicker_title">Custom Date</span>
                        <span class="text-primary font-size-base font-weight-bolder" id="kt_dashboard_daterangepicker_date">
                            @if(request()->start)
                                {{ date('M j', strtotime(request()->start)) . ' - ' }}
                            @endif
                            
                            @if(request()->end)
                                {{ date('M j', strtotime(request()->end)) }}
                            @endif
                        </span>
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <div class="form-group">
                        <div class="input-group">
                            <input wire:model="search" type="search" class="form-control" placeholder="Search for..." />

                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-sm-12  table-responsive">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                            <thead>
                                <tr>
                                    <th>Receipt no.</th>
                                    <th>SR/DR No.</th>
                                    <th>Date</th>
                                    <th>Employee</th>
                                    <th>Customer</th>
                                    <th>Total Sales</th>
                                    <th>Payment Type</th>
                                    <th></th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach ($carts as $cart)
                                <tr>
                                    <td>
                                        {{ $cart->reference_number }}
                                    </td>
                                    <td>
                                        @if ($cart->si_number)
                                            {{ $cart->si_number }}
                                        @elseif ($cart->dr_number)
                                            {{ $cart->dr_number }}
                                        @else
                                            No DR/SR No. attached
                                        @endif
                                    </td>
                                    <td>{{ $cart->receipt_date }}</td>
                                    <td>
                                        @if ($cart->salesman)
                                             <a href="{{ route('users.show', $cart->salesman->id) }}">{{ $cart->salesman->name }}</a>
                                        @else
                                             <a href="{{ route('users.show', $cart->user->id) }}">{{ $cart->user->name }}</a>
                                        @endif
                                    </td>
                                    <td>
                                        @if($cart->customer)
                                            <a href="{{ route('customers.show', $cart->customer->id) }}">
                                                {{ $cart->customer->name }}
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @money($cart->total_sales ?? 0, 'PHP')
    
                                            @if ($cart->paymentAmountDetails->isNotEmpty())
                                                <button onclick="Livewire.emit('openModal', 'modal.payment.payment-amount-details', {{ json_encode(['cartId' => $cart->id]) }})"
                                                    wire:key="cart-{{ $cart->id }}-amount-details"
                                                    class="ml-1">
                                                    <i class="las la-external-link-square-alt text-primary icon-lg"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                    <td>{{ $cart->payment_type }}</td>
                                    <td>
                                        @can('carts_show')
                                            <a href="{{ route('reports.receiptDetail', $cart->id) }}" class="btn btn-sm btn-clean btn-icon" title="View details">
                                                <i class="la la-eye"></i>
                                            </a>
                                        @endcan
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
    
                        </table>
                        <!--end: Datatable-->
    
                        @if(method_exists($carts, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $carts->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::Card-->
</div>

@push('scripts')
    <script>
        $('#filterReceiptNumber').on('change', function (e) {
            @this.set('selectedReceiptNumber', e.target.value);
        });
        $('#filterModeOfPayment').on('change', function (e) {
            @this.set('selectedModeOfPayment', e.target.value);
        });
        $('#selectedAccountType').on('change', function (e) {
            @this.set('selectedAccountType', e.target.value);
        });
    </script>

    <script>
      window.addEventListener('swal:confirm', event => {
          Swal.fire({
              title: "Are you sure?",
              text: "Cancel Transaction!",
              icon: "warning",
              showCancelButton: true,
              confirmButtonText: "Confirm!",
              cancelButtonText: "Cancel!",
              reverseButtons: true
          }).then(function(result) {
              if (result.value) {
                  @this.confirmCancel(event.detail.customerId, event.detail.collectionTransactionId);
              }
          });
      });
    </script>
    <script>
        $(function () {
            var start = moment("{{ request()->start ?? now() }}");
            var end = moment("{{ request()->end ?? now() }}");
            var startDate = "";
            var endDate = "";

            function cb(start, end, label) {
                var title = '';
                var range = '';

                if ((end - start) < 100 || label == 'Today') {
                    title = 'Today:';
                    range = start.format('MMM D');
                } else {
                    range = start.format('MMM D') + ' - ' + end.format('MMM D');
                }

                $('#kt_dashboard_daterangepicker_date').html(range);
                $('#kt_dashboard_daterangepicker_title').html(title);
            }

            $('#kt_dashboard_daterangepicker').daterangepicker({
                    startDate: start,
                    endDate: end,
                    opens: 'left',
                    buttonClasses: ['btn btn-default'],
                    applyClass: 'btn-small btn-primary',
                    cancelClass: 'btn-small',
                    format: 'YYYY-MM-DD',
                    separator: ' to ',
                    locale: {
                        applyLabel: 'Submit',
                        fromLabel: 'From',
                        toLabel: 'To',
                        customRangeLabel: 'Custom Range',
                        monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August',
                            'September', 'October', 'November', 'December'
                        ],
                        firstDay: 1
                    }
                },
                function (start, end, label) {
                    console.log("Callback has been called!");
                    startDate = start;
                    endDate = end;

                    cb(start, end, '');

                });

            $(document).on('click', '.daterangepicker .applyBtn', function (e) {
                @this.set('startDateRange', startDate.format('YYYY-MM-DD'));
                @this.set('endDateRange', endDate.format('YYYY-MM-DD'));
                console.log(startDate.format('YYYY-MM-DD'));
                console.log(endDate.format('YYYY-MM-DD'));

                if (!startDate) {
                    @this.set('endDateRange', start.format('YYYY-MM-DD'));
                }
            });

        })

    </script>
@endpush
