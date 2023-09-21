<div>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Payable Transaction Details
                        </h3>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Partner</span>
                                            </td>
                                            <td>
                                                @switch($payable->partner_type)
                                                    @case(App\Models\Customer::class)
                                                        <a target="_blank"
                                                            href="{{ route('customers.show', $payable->partner->id) }}">
                                                        @break
        
                                                    @case(App\Models\Supplier::class)
                                                        <a target="_blank"
                                                            href="{{ route('suppliers.show', $payable->partner->id) }}">
                                                        @break
        
                                                    @case(App\Models\Employee::class)
                                                        <a target="_blank"
                                                            href="{{ route('employees.show', $payable->partner->id) }}">
                                                        @break
        
                                                    @case(App\Models\Asset::class)
                                                        <a target="_blank"
                                                            href="{{ route('assets.show', $payable->partner->id) }}">
                                                        @break
        
                                                    @case(App\Models\CompanyDetail::class)
                                                        <a target="_blank" href="{{ route('companyDetails.index') }}">
                                                        @break
        
                                                    @default
                                                        <a>
                                                @endswitch
                                                    {{ $payable->partner_name }}
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Transaction</span>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-col">
                                                    @switch($payableTransaction->source_type)
                                                        @case(App\Models\PurchaseOrder::class)
                                                            <a
                                                                href="{{ route('purchaseOrders.show', $payableTransaction->source->id) }}">
                                                                <span> Purchase Order </span>
                                                            </a>
                                                        @break

                                                        @case(App\Models\Expense::class)
                                                            <a href="{{ route('expenses.show', $payableTransaction->source->id) }}">
                                                                <span> Expenses </span>
                                                            </a>
                                                        @break

                                                        @case(App\Models\AssetMaintenance::class)
                                                            @php
                                                                $assetMaintenance = App\Models\AssetMaintenance::find($payable->partner->id);
                                                            @endphp
                                                            <a href="{{ route('assets.maintenanceDetails', [$assetMaintenance->asset_id, $payable->partner->id]) }}">
                                                                <span> Asset Maintenance </span>
                                                            </a>
                                                        @break

                                                        @case(App\Models\Disbursement::class)
                                                            <span> Disbursement </span>
                                                            <span class="text-muted"> Payment to:
                                                                <span class="text-info">
                                                                    @switch($payableTransaction->source->payableTransaction->source_type)
                                                                        @case(App\Models\PurchaseOrder::class)
                                                                            {{ $payableTransaction->source->payableTransaction->source->name }}
                                                                            ({{ $payableTransaction->source->payableTransaction->source->purchase_order_no }})
                                                                        @break

                                                                        @case(App\Models\Liquidation::class)
                                                                            {{ $payableTransaction->source->payableTransaction->source->pettyCash->purpose }}
                                                                            ({{ $payableTransaction->source->payableTransaction->source->series_id }})
                                                                        @break

                                                                        @case(App\Models\EmployeeLoan::class)
                                                                            {{ $payableTransaction->source->payableTransaction->source->title }}
                                                                        @break

                                                                        @default
                                                                            {{ $payableTransaction->source->payableTransaction->source->particulars }}
                                                                    @endswitch
                                                                </span>
                                                            </span>
                                                        @break

                                                        @case(App\Models\BadOrder::class)
                                                            <a
                                                                href="{{ route('cart.details', $payableTransaction->source->cartItem->cart_id) }}">
                                                                <span> Bad Order </span>
                                                            </a>
                                                        @break

                                                        @case(App\Models\Refund::class)
                                                            <a
                                                                href="{{ route('cart.details', $payableTransaction->source->cartItem->cart_id) }}">
                                                                <span> Refund </span>
                                                            </a>
                                                        @break

                                                        @case(App\Models\CancelTransaction::class)
                                                            <span> Cancel </span><br>
                                                            <span class="text-muted"> Cancelled:
                                                                <span class="text-info">
                                                                    @if ($payableTransaction->reference->source_type == 'App\Models\PurchaseOrder')
                                                                        {{ $payableTransaction->reference->source->name }}
                                                                        ({{ $payableTransaction->reference->source->purchase_order_no }})
                                                                    @else
                                                                        {{ $payableTransaction->reference->source->particulars }}
                                                                    @endif
                                                                </span>
                                                            </span>
                                                        @break

                                                        @case(App\Models\Liquidation::class)
                                                            <a
                                                                href="{{ route('pettyCashes.show', $payableTransaction->source->pettyCash->id) }}">
                                                                <span> Petty Cash </span>
                                                            </a>
                                                        @break

                                                        @case(App\Models\Payroll::class)
                                                            <a href="{{ route('payrolls.show', $payableTransaction->source_id) }}">
                                                                <span> Payroll </span>
                                                            </a>
                                                        @break

                                                        @case(App\Models\CashAdvanceTransaction::class)
                                                            <a href="{{ route('cashAdvances.show', $payableTransaction->source->cash_advance_id) }}"
                                                                target="_blank">
                                                                <span> Cash Advance </span>
                                                            </a>
                                                        @break

                                                        @case(App\Models\EmployeeLoan::class)
                                                            <a href="{{ route('employeeLoans.show', $payableTransaction->source->id) }}">
                                                                <span> Loan </span>
                                                            </a>
                                                            @break
                                                    @endswitch
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Particulars</span>
                                            </td>
                                            <td>
                                                @switch($payableTransaction->source_type)
                                                    @case(App\Models\BadOrder::class)
                                                        {{ $payableTransaction->source->remarks }}
                                                    @break

                                                    @case(App\Models\Refund::class)
                                                        {{ $payableTransaction->source->remarks }}
                                                    @break

                                                    @case(App\Models\Expense::class)
                                                        {{ $payableTransaction->source->particulars }}
                                                    @break

                                                    @case(App\Models\Disbursement::class)
                                                        {{ $payableTransaction->source->particulars }}
                                                    @break

                                                    @case(App\Models\PurchaseOrder::class)
                                                        {{ $payableTransaction->source->name }}
                                                        ({{ $payableTransaction->source->purchase_order_no }})
                                                    @break

                                                    @case(App\Models\Liquidation::class)
                                                        {{ $payableTransaction->source->pettyCash->purpose }}
                                                        ({{ $payableTransaction->source->series_id }})
                                                    @break

                                                    @case(App\Models\CashAdvanceTransaction::class)
                                                        {{ $payableTransaction->source->description }}
                                                    @break

                                                    @case(App\Models\AssetMaintenance::class)
                                                        {{ $payableTransaction->source->description }}
                                                    @break

                                                    @case(App\Models\EmployeeLoan::class)
                                                        {{ $payableTransaction->source->title }}
                                                    @break

                                                    @default
                                                        {{ $payableTransaction->source->particulars }}
                                                    @break
                                                @endswitch
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Amount</span>
                                            </td>
                                            <td>
                                                @if ($payableTransaction->source_type != 'App\Models\Disbursement' && $payableTransaction->source_type != 'App\Models\CancelTransaction')
                                                    @money($payableTransaction->amount ?? 0, 'PHP')
                                                @else
                                                    -@money($payableTransaction->amount ?? 0, 'PHP')
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Balance</span>
                                            </td>
                                            <td>
                                                @if ($payableTransaction->source_type != 'App\Models\Disbursement' && $payableTransaction->source_type != 'App\Models\CancelTransaction')
                                                    @money($payableTransaction->balance ?? 0, 'PHP')
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Bank Details</span>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <span>{{ $payableTransaction->source->bank_name }}</span>
                                                    <span>{{ $payableTransaction->source->check_number }}</span>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Due Date</span>
                                            </td>
                                            <td>
                                                @if ($payableTransaction->due_date_at)
                                                    {{ Carbon\Carbon::parse($payableTransaction->due_date_at)->format('M j, Y') }}
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Remarks</span>
                                            </td>
                                            <td>
                                                @if ($payableTransaction->remarks)
                                                    {{ $payableTransaction->remarks }}
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Date Created</span>
                                            </td>
                                            <td>
                                                {{ Carbon\Carbon::parse($payableTransaction->created_at)->format('M j, Y') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="align-top">
                                                @livewire(
                                                    'uploads.upload-care',
                                                    [
                                                        'fileId' => $payableTransaction->id,
                                                        'fileType' => get_class($payableTransaction),
                                                        'parentLivewireComponent' => 'payable.transaction-details',
                                                        'parentListener' => 'refresh',
                                                        'buttonLabel' => 'Upload File',
                                                    ],
                                                    key('payable-transaction-upload-file-' . $payableTransaction->id),
                                                )
                                            </td>
                                            <td class="align-top" colspan="2">
                                                <div class="d-flex align-items-center flex-wrap">
                                                    @foreach ($supportingFiles as $file)
                                                        <button class="btn btn-light d-flex align-items-center font-weight-bold mr-2 mb-2">
                                                            <a href="{{ $file->url }}" target="_blank">
                                                                <i class="{{ $file->data['isImage'] ? 'flaticon2-photograph' : 'flaticon-file-2' }}"></i>
                                                                <span class="text-dark-50">
                                                                    {{ $file->name }}
                                                                </span>
                                                            </a>
                                                            <i wire:click="edit({{ $file->id }})" wire:loading.remove wire:target="edit({{ $file->id }})" class="flaticon-edit text-warning ml-5"></i>
                                                            <span wire:loading wire:target="edit({{ $file->id }})" class="spinner spinner-track spinner-warning spinner-sm ml-5 mr-6" role="status" aria-hidden="true"></span>
                                                            <i wire:click="delete({{ $file->id }})" wire:loading.remove wire:target="delete({{ $file->id }})" class="flaticon-delete text-danger ml-1"></i>
                                                            <span wire:loading wire:target="delete({{ $file->id }})" class="spinner spinner-track spinner-danger spinner-sm ml-1 mr-6" role="status" aria-hidden="true"></span>
                                                        </button>
                                                    @endforeach
                                                </div>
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
        
        @if ($disbursements->isNotEmpty())
            <div class="col-md-12">
                <div class="card card-custom gutter-b">
                    <div class="card-header flex-wrap">
                        <div class="card-title d-flex justify-content-between">
                            <h3 class="card-label">
                                Disbursements
                            </h3>
                        </div>
                    </div>
                
                    <div class="card-body pt-0">
                        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                            <div class="row">
                                <div wire:loading class="col-md-12 mt-8">
                                    <div class="w-100 d-flex justify-content-center align-items-center">
                                        <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                                        <span class="text-dark-75 text-xl">Loading...</span>
                                    </div>
                                </div>
                                <div wire:loading.remove class="col-md-12">
                                    <table
                                        class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                        <thead>
                                            <th>Particulars</th>
                                            <th>Mode of Payment</th>
                                            <th>Amount</th>
                                            <th>Disburse At</th>
                                        </thead>
                                        <tbody>
                                            @foreach ($disbursements as $disbursement)
                                                <tr>
                                                    <td>
                                                        {{ $disbursement->particulars }}
                                                    </td>
                                                    <td>
                                                        {{ $disbursement->mode_of_payment }}
                                                    </td>
                                                    <td>
                                                        @money($disbursement->amount, 'PHP')
                                                    </td>
                                                    <td>
                                                        {{ date('F j, Y', strtotime($disbursement->disburse_at)) }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    @if(method_exists($disbursements, 'links'))
                                        <div class="d-flex justify-content-center">
                                            {{ $disbursements->links() }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif      
    </div>
</div>
