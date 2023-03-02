<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap d-flex justify-content-between align-items-center">
            <div class="card-title">
                <h3 class="card-label">
                    Borrower Bank Transactions
                </h3>
            </div>
            <div class="card-toolbar">
                <div class="col-md-12 d-flex">
                    <div class="w-100" wire:ignore>
                        <div class="input-group w-100 d-flex flex-nowrap">
                            <select wire:model="selectedBankType" name="selectedBankType"
                                id="bank-type" class="form-control searchable-select">
                                <option value="All">All</option>
                                @foreach ($bankTypes as $bankType)
                                    <option value="{{ $bankType }}">{{ $bankType }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">
                                    Bank <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body pt-5">
            <div class="row justify-content-end">
                <div class="w-100">
                    <div class="input-group">
                        <input wire:model="search" type="search" class="form-control" name="search"
                            placeholder="Search for..." />
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 overflow-x-auto">
                        @if ($borrowerBankTransactions->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline table-head-bg">
                                <thead>
                                    <tr>
                                        <th class="whitespace-no-wrap"
                                            style="padding-left: 13px !important; width: 25%">Bank</th>
                                        <th class="whitespace-no-wrap">Description</th>
                                        <th class="whitespace-no-wrap">Amount</th>
                                        <th class="whitespace-no-wrap">Type</th>
                                        <th class="whitespace-no-wrap">Bank Date</th>
                                        <th class="whitespace-no-wrap">Remarks</th>
                                        <th class="whitespace-no-wrap">Date Created</th>
                                        <th class="whitespace-no-wrap">User</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($borrowerBankTransactions as $transaction)
                                        <tr>
                                            <td style="padding-left: 13px !important; width: 25%">
                                                <span class="text-dark-75 line-height-sm d-block">
                                                    {{ $transaction->bank->name }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-dark-75 line-height-sm d-block">
                                                    {{ $transaction->description }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-dark-75 line-height-sm d-block">
                                                    @money($transaction->amount ?? 0, 'PHP')
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-dark-75 line-height-sm d-block">
                                                    {{ ucwords($transaction->type) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-dark-75 line-height-sm d-block">
                                                    {{ date('F j, Y', strtotime($transaction->bank_date)) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-dark-75 line-height-sm d-block">
                                                    {{ $transaction->remarks }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-dark-75 line-height-sm d-block">
                                                    {{ date('F j, Y', strtotime($transaction->created_at)) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-dark-75 line-height-sm d-block">
                                                    {{ $transaction->user->name }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="w-100 d-flex justify-content-center">
                                <div class="d-flex flex-col align-items-center">
                                    <span class="svg-icon svg-icon-primary svg-icon-8x">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                            viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path
                                                    d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z"
                                                    fill="#000000" opacity="0.3" />
                                                <path
                                                    d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z"
                                                    fill="#000000" />
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                    @if ($search)
                                        <span class="text-lg text-dark mt-5">There are no results found for
                                            "{{ $search }}".</span>
                                    @else
                                        <span class="text-lg text-dark mt-5">There are currently no transactions.</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                        <div class="d-flex justify-content-center">
                            {{ $borrowerBankTransactions->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@push('scripts')
<script>
    $(document).ready(function() {
        renderRequirementSubmittedSelect();
    })

    function renderRequirementSubmittedSelect() {
        $('#bank-type').select2({
            placeholder: 'Select bank.',
            width: "100%",
        });

        $('#bank-type').on('change', function(e) {
            @this.set('selectedBankType', e.target.value);
        });
    }
</script>
@endpush
