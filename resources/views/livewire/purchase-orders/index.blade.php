<div class="card card-custom gutter-b">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Purchase Order
            </h3>
        </div>
        <div class="card-toolbar">
            <div wire:ignore class="d-flex align-items-center">
                <a class="btn btn-sm font-weight-bold" id="kt_dashboard_daterangepicker" data-toggle="tooltip"
                    title="select due date daterange" data-placement="left">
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

                <button wire:click="close" id="closeDateFilter" class="mt-1 mr-2" style="display:none;" title="Clear daterange" data-toggle="tooltip">
                    <span><i class="las la-times-circle"></i></span>
                </button>
            </div>
            <a href="{{ route('purchaseOrders.exportPurchaseOrders', [
                'search' => $search,
                'selectedState' => $selectedState,
                'selectedSupplier' => $selectedSupplier,
                'term' => $selectedSupplier,
                'startDateRange' => $startDateRange,
                'endDateRange' => $endDateRange,
            ]) }}" class="btn btn-sm btn-primary">
                <i class="icon-md la la-download"></i>Export
            </a>
      </div>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="form-group w-100">
              <div class="input-group">
                  <input wire:model="search" type="search" class="form-control" placeholder="Search for..."/>
                  <div class="input-group-append">
                      <button class="btn btn-secondary" type="submit">Search</button>
                  </div>
              </div>
            </div>
            <div class="w-100 d-flex justify-content-between align-items-center">
                <div class="col-md-4 d-flex pl-0">
                    <div class="w-100" wire:ignore>
                        <div class="input-group w-100 d-flex flex-nowrap">
                            <select wire:model="selectedState" name="state" id="state" class="form-control searchable-select">
                                <option value="All">All</option>
                                @foreach($purchaseOrderStates as $purchaseOrderState)
                                    <option value="{{ $purchaseOrderState }}">{{ $purchaseOrderState }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit"><i class="la la-filter"></i>State</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 d-flex px-0">
                    <div class="w-100" wire:ignore>
                        <div class="input-group w-100 d-flex flex-nowrap">
                            <select id="supplier-select"
                                class="appearance-none border rounded p-3 text-gray-700 leading-tight focus:outline-none text-md">
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit"><i class="la la-filter"></i>Supplier</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 d-flex pr-0">
                    <div class="w-100" wire:ignore>
                        <div class="input-group w-100 d-flex flex-nowrap">
                            <select wire:model="selectedTerm" name="term" id="term" class="form-control searchable-select">
                                <option value="All">All</option>
                                @foreach($terms as $term)
                                    <option value="{{ $term }}">{{ $term }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit"><i class="la la-filter"></i>Term</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    <!--begin: Datatable-->
                    <table
                        class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Supplier</th>
                                <th class="whitespace-no-wrap">Total Amount</th>
                                <th>Terms</th>
                                <th class="whitespace-no-wrap">Due Date</th>
                                <th>State</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($purchaseOrders as $purchaseOrder)
                                <tr class="po-row">
                                    <td class="whitespace-no-wrap">
                                        <div class="d-flex align-items-center">
                                            @if($purchaseOrder->payableTransaction && $purchaseOrder->payableTransaction->balance == 0)
                                                <span class="bullet bullet-bar bg-success align-self-stretch"></span>
                                            @endif
                                            @if($purchaseOrder->payableTransaction && $purchaseOrder->payableTransaction->balance == $purchaseOrder->total_amount)
                                                <span class="bullet bullet-bar bg-secondary align-self-stretch"></span>
                                            @endif
                                            @if($purchaseOrder->payableTransaction && $purchaseOrder->payableTransaction->balance !== $purchaseOrder->total_amount && $purchaseOrder->payableTransaction->balance != 0)
                                                <span class="bullet bullet-bar bg-warning align-self-stretch"></span>
                                            @endif
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3 line-height-md">
                                                    <span class="text-dark-75 d-block">
                                                        {{ $purchaseOrder->name }}
                                                    </span>
                                                    <span class="text-muted font-weight-bold">
                                                        {{ $purchaseOrder->purchase_order_no }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        @if ($purchaseOrder->supplier)
                                            <a href="{{ route('suppliers.show', $purchaseOrder->supplier->id) }}">
                                                {{ $purchaseOrder->supplier->name }}
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        @money($purchaseOrder->total_ordered_amount ?? 0, 'PHP')
                                    </td>

                                    <td>
                                        {{ $purchaseOrder->terms }}
                                    </td>

                                    <td>
                                        @if ($purchaseOrder->due_date_at)
                                            <span class="text-uppercase whitespace-no-wrap">
                                                {{ date_format($purchaseOrder->due_date_at, 'M-d-y')  }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @switch($purchaseOrder->state)
                                            @case(App\Enums\PurchaseOrderState::COMPLETED)
                                                <span class="label label-light-success label-inline whitespace-no-wrap text-uppercase">
                                                    {{ $purchaseOrder->state }}
                                                </span>
                                            @break
                                            @case(App\Enums\PurchaseOrderState::IN_PROGRESS)
                                                <span class="label label-light-warning label-inline whitespace-no-wrap text-uppercase">
                                                    {{ $purchaseOrder->state }}
                                                </span>
                                            @break
                                            @case(App\Enums\PurchaseOrderState::CANCELLED)
                                                <span class="label label-light-danger label-inline whitespace-no-wrap text-uppercase">
                                                    {{ $purchaseOrder->state }}
                                                </span>
                                            @break
                                        @endswitch
                                    </td>

                                    <td class="text-right">
                                        <div class="dropdown dropdown-inline">
                                            <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <i class="ki ki-bold-more-ver"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                <ul class="navi navi-hover">
                                                    <li class="navi-item">
                                                        <a href="{{ route('purchaseOrders.show', $purchaseOrder->id) }}" class="navi-link">
                                                            <span class="navi-icon"><i class="las la-eye"></i></i></span>
                                                            <span class="navi-text">View Purchase Order</span>
                                                        </a>
                                                    </li>

                                                    @if ($purchaseOrder->state == 'In Progress' && $purchaseOrder->purchaseOrderItems()->whereHas('inventories')->count() <= 0)
                                                        <li class="navi-item">
                                                            <a href="{{ route('purchaseOrders.setDueDate', $purchaseOrder->id) }}" class="navi-link">
                                                                <span class="navi-icon"><i class="la la-calendar"></i></span>
                                                                <span class="navi-text">Set Due Date</span>
                                                            </a>
                                                        </li>

                                                        <li class="navi-item">
                                                            <a wire:click="cancel({{ $purchaseOrder->id }})" class="navi-link cursor-pointer">
                                                                <span class="navi-icon">
                                                                    <i class="las la-window-close"></i>
                                                                </span>
                                                                <span class="navi-text">Cancel Purchase Order</span>
                                                            </a>
                                                        </li>
                                                    @endif
                                                    @if($purchaseOrder->state == App\Enums\PurchaseOrderState::CANCELLED && auth()->user()->hasAnyRole(['Super Admin', 'Manager', 'Purchaser']))
                                                        <li class="navi-item">
                                                            <a wire:click="retrieve({{ $purchaseOrder->id }})" class="navi-link cursor-pointer">
                                                                <span class="navi-icon">
                                                                    <i class="flaticon2-time"></i>
                                                                </span>
                                                                <span class="navi-text">Retrieve Purchase Order</span>
                                                            </a>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!--end: Datatable-->

                    @if(method_exists($purchaseOrders, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $purchaseOrders->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#state').on('change', function (e) {
          @this.set('selectedState', e.target.value);
        });
        $('#term').on('change', function (e) {
          @this.set('selectedTerm', e.target.value);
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

            document.getElementById('closeDateFilter').style.display = "block";

            if (!startDate) {
                @this.set('endDateRange', start.format('YYYY-MM-DD'));
            }
          });

          $(document).on('click', '#closeDateFilter', function (e) {
            $('#kt_dashboard_daterangepicker_date').html('');
            $('#kt_dashboard_daterangepicker_date').html('Custom Date');

            document.getElementById('closeDateFilter').style.display = "none";
          });
        })
    </script>
    <script>
        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "Cancel Purchase Order!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Confirm!",
                cancelButtonText: "Cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmCancel(event.detail.purchaseOrderId);
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            renderSuppliersSelect();
        });

        function renderSuppliersSelect() {
            $('#supplier-select').select2({
                placeholder: 'Select supplier.',
                width: "100%",
                ajax: {
                    url: "{{ route('purchaseOrders.suppliers') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function (data) {
                        console.log('has more pages: ', data.hasMorePages)
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            $('#supplier-select').on('change', function(e) {
                @this.set('selectedSupplier', e.target.value);
            });
        }
    </script>
@endpush
