<div>
    <div class="row">
        <div class="col-md-4">
            <div class="card card-custom bgi-no-repeat gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
                <div class="card-body">
                    <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                        {{ $totalDocumentHistoryCount }}
                    </span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        Total Documents
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom bgi-no-repeat gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
                <div class="card-body">
                    <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                        {{ $completedDocumentHistoryCount }}
                    </span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        Completed
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom bgi-no-repeat gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
                <div class="card-body">
                    <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                        {{ $pendingDocumentHistoryCount }}
                    </span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        In Progress
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    {{ $documentType }} Documents
                </h3>
            </div>
        </div>
        <div class="card-body">
            <div class="row justify-content-end">
                <div class="col-md-6">
                    <div class="form-group">
                        <div class="input-group">
                            <input wire:model="search" type="text" class="form-control"
                                placeholder="Search for..." />
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div wire:ignore>
                        <div class="input-group">
                            <select wire:model="selectedStatus" name="status" id="status"
                                class="form-control searchable-select" style="width: 83%">
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}">
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>

                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">
                                    Status
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        @if ($documentHistories->isNotEmpty())
                            <table
                                class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($documentHistories as $documentHistory)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($documentHistory->name, 0, 3)) }}
                                                        </div>
                                                    </div>
                                                    <div class="ml-3">
                                                        <span class="d-block text-muted">
                                                            {{ $documentHistory->name }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if ($documentHistory->is_done)
                                                    <span
                                                        class="font-weight-bolder label label-sm label-light-success label-inline p-2">
                                                        Completed
                                                    </span>
                                                @else
                                                    <span
                                                        class="font-weight-bolder label label-sm label-light-danger label-inline p-2">
                                                        In-progress
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-right">
                                                <button wire:click="previewDocument({{ $documentHistory }})"
                                                    class="btn btn-icon btn-clean">
                                                    <i class="la la-download"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-center">
                                {{ $documentHistories->links() }}
                            </div>
                        @else
                            <img src="{{ asset('images/empty-state/document.png') }}" style="width: 200px;"
                                class="rounded mx-auto d-block" alt="No document logo.">
                            @if ($search)
                                <h1 class="text-center">No {{ $documentType }} Found</h1>
                                <p class="text-center">Your search: "<strong>{{ $search }}</strong>",</p>
                                <p class="text-center">didn't match any document.</p>
                                <p class="text-center">Try different keywords and try again.</p>
                            @else
                                <h1 class="text-center">No {{ $documentType }} Document</h1>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#status').on('change', function(e) {
            @this.set('selectedStatus', e.target.value);
        });
    </script>
@endpush
