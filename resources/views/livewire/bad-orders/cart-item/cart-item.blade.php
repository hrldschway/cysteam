<div>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-custom">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                          Bad Order Details
                        </h3>
                    </div>
                </div>
  
                <div class="card-body pt-0">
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
                                                  {{ date('F j, Y', strtotime($badOrder->created_at)) }}
                                              </td>
                                          </tr>
                                          <tr>
                                              <td class="align-top">
                                                  @livewire(
                                                      'uploads.upload-care',
                                                      [
                                                          'fileId' => $badOrder->id,
                                                          'fileType' => get_class($badOrder),
                                                          'parentLivewireComponent' => 'bad-orders.cart-item.cart-item',
                                                          'parentListener' => 'refresh',
                                                          'buttonLabel' => 'Upload File',
                                                      ],
                                                      key('bad-order-upload-file-' . $badOrder->id),
                                                  )
                                              </td>
                                              <td class="align-top">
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
    </div>
</div>
