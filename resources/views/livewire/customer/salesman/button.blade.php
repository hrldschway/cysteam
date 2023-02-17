<div>
    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
        <tbody>
            <tr>  
                <td style="width: 25%;">
                    <span class="text-muted"> Salesperson</span>
                </td>
                <td class="d-flex justify-content-between align-items-center">
                    @if($customer->salesperson)
                    <a href="{{ route('users.show', $customer->salesperson->id) }}">
                        {{ $customer->salesperson->user->name }}
                    </a>
                    @else
                        <button class="btn btn-sm btn-primary" wire:click="$emit('openModal', 'customer.salesman.form', {{ json_encode(['customerId' => $customer->id]) }})">
                            Attach Salesperson
                        </button>
                    @endif
                
                    @if($customer->salesperson)
                        <button wire:click.prevent="detach()" class="btn btn-sm btn-danger">
                            <i class="flaticon2-cross icon-xs"></i>
                            Detach Salesperson
                        </button>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>
</div>
