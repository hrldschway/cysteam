<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="text-md">{{ session('message') }}</span>
            </div>
        </div>
    @endif

    <div class="row mb-5">
        <div class="col-xl-3">
            <div class="card card-custom card-stretch">
              <div class="card-body">
                  <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">{{ $totalBadStock }}</div>
                            <div class="text-black-50 font-size-h6 font-weight-bold">Bad Stock</div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="flaticon-exclamation text-success icon-3x"></i>
                        </div>
                  </div>
              </div>
            </div>
          </div>
    
      <div class="col-xl-3">
        <div class="card card-custom card-stretch">
          <div class="card-body">
              <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">{{ $totalBreakages }}</div>
                        <div class="text-black-50 font-size-h6 font-weight-bold">Breakages</div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="flaticon-close text-warning icon-3x"></i>
                    </div>
              </div>
          </div>
        </div>
      </div>
    
      <div class="col-xl-3">
        <div class="card card-custom card-stretch">
          <div class="card-body">
              <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">{{ $totalLosses }}</div>
                        <div class="text-black-50 font-size-h6 font-weight-bold">Losses</div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="flaticon2-magnifier-tool text-primary icon-3x"></i>
                    </div>
              </div>
          </div>
        </div>
      </div>
    
      <div class="col-xl-3">
        <div class="card card-custom card-stretch">
          <div class="card-body">
              <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">{{ $totalObsolete }}</div>
                        <div class="text-black-50 font-size-h6 font-weight-bold">Obsolete</div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="flaticon2-box-1 text-primary icon-3x"></i>
                    </div>
              </div>
          </div>
        </div>
      </div>
    </div>

    <div class="d-flex justify-end mb-5">
    <a class="btn btn-primary ml-2" href="
        {{ route('inventoryAdjustments.export', 
        ['adjustmentType' => $adjustmentType, 'startDate' => $this->startDate, 'endDate' => $this->endDate])}}">
            <i class="icon-xl la la-download"></i> Export
    </a>
    </div>
    
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Inventory Adjustment
                </h3>
            </div>
            <div class="card-toolbar">
                <x-jet-button wire:click="openCreateModal">
                    <i class="icon-xl la la-plus text-white mr-2"></i>Create Inventory Adjustment
                </x-jet-button>
        
                <x-jet-dialog-modal wire:model="isModal">
                    <x-slot name="title">
                    {{ $inventoryAdjustmentId ? 'Edit' : 'Create' }} Inventory Adjustment
                    </x-slot>
        
                    <x-slot name="content">
                    @include('livewire.inventory-adjustments.create')
                    </x-slot>
                </x-jet-dialog-modal>
            </div>
        </div>
        <div class="card-body">
            <div class="row justify-content-end">
                <div class="col-md-6">
                    <div class="form-group">
                        <div class="input-group">
                            <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div wire:ignore>
                        <div class="input-group">
                            <select wire:model="adjustmentType" name="adjustment_type" id="adjustment_type" class="form-control searchable-select" style="width: 80%">
                                <option value="All">All</option>
                                @foreach($adjustmentTypes as $adjustmentType)
                                    <option value="{{ $adjustmentType }}">{{ $adjustmentType }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">Type<i class="la la-filter"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if($inventoryAdjustments->isNotEmpty())
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Date</th>
                                    <th>Quantity</th>
                                    <th>Adjustment Type</th>
                                    <th>Transaction Type</th>
                                    <th>Employee</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($inventoryAdjustments as $inventoryAdjustment)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if ($inventoryAdjustment->item->thumbnails()->isNotEmpty())
                                            <img src="{{ Storage::url($inventoryAdjustment->item->thumbnails()->first()->id . '/conversions/thumbnail/' . $inventoryAdjustment->item->thumbnails()->first()->file_name) }}"
                                                class="img-thumbnail text-center" style="height: 60px"
                                                alt="{{ $inventoryAdjustment->item->name }} image.">
                                            @else
                                            <div class="symbol symbol-60 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ strToUpper(substr($inventoryAdjustment->item->name, 0, 3)) }}
                                                </div>
                                            </div>
                                            @endif
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $inventoryAdjustment->item->name }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-left">
                                            <span class="line-height-sm d-block pb-2">
                                                {{ Carbon\Carbon::parse($inventoryAdjustment->date)->format('F j, Y') }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-left">
                                            <span class="line-height-sm d-block pb-2">
                                                {{ $inventoryAdjustment->quantity }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-left">
                                            <span class="line-height-sm d-block pb-2">
                                                {{ $inventoryAdjustment->adjustment_type }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-left">
                                            <span class="line-height-sm d-block pb-2">
                                                {{ $inventoryAdjustment->transaction_type }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-left">
                                            <span class="line-height-sm d-block pb-2">
                                                {{ $inventoryAdjustment->user->name }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('inventoryAdjustments.show', $inventoryAdjustment->id) }}"
                                            class="btn btn-sm btn-clean btn-icon">
                                            <i class="la la-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @if(method_exists($inventoryAdjustments, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $inventoryAdjustments->links() }}
                            </div>
                        @endif
                        @else
                            @include('livewire.inventory-adjustments.empty')
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#adjustment_type').on('change', function (e) {
            @this.set('adjustmentType', e.target.value);
        });
    </script>
@endpush