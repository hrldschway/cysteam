<div>
    <div class="card card-custom">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    {{ $customer->name }}'s Wallet
                </h3>
            </div>

            <div class="card-toolbar">
                <button wire:click="close" class="btn btn-danger mr-2">
                    <i class="las la-times"></i>
                </button>

                <button wire:click="useWallet" class="btn btn-primary float-right">
                    <i class="las la-check"></i>
                </button>
            </div>
        </div>

        <div class="card-body">
            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                <thead>
                    <tr>
                        <th>Source</th>
                        <th>Amount</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($wallet->walletTransactions as $walletTransaction)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <input wire:model="selectedWalletTransactions" wire:key="wallet-transaction-{{ $walletTransaction }}"
                                        value="{{ $walletTransaction->id }}" type="checkbox" class="form-checkbox h-5 w-5 text-green-500 mr-3">

                                    <div class="ml-3">
                                        <span class="text-dark-75 line-height-sm d-block">
                                            {{ preg_replace('/(?|([A-Z])([A-Z][a-z])|([a-z])([A-Z]))/','$1 $2', class_basename($walletTransaction->source)) }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="ml-3">
                                    <span class="text-dark-75 line-height-sm d-block">
                                        @money($walletTransaction->amount ?? 0, 'PHP')
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
