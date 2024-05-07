<div class="col-sm-12">
    <table
        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
        <tbody>
            <tr>
                <td style="width: 25%;">
                    <span class="text-muted">
                        Name:
                    </span>
                </td>
                <td>
                    {{ $user->name }} 
                    @if($user->is_suspended)
                        <span class="label label-danger label-inline font-weight-bold ml-2">SUSPENDED</span>
                    @endif
                </td>
            </tr>

            <tr>
                <td style="width: 25%;">
                    <span class="text-muted">
                        Email:
                    </span>
                </td>
                <td>
                    {{ $user->email }}
                </td>
            </tr>

            <tr>
                <td style="width: 25%;">
                    <span class="text-muted">
                        Allow Multiple Devices:
                    </span>
                </td>
                <td>
                    <span class="switch switch-primary">
                        <label>
                            <input wire:click="toggleAllowMultipleDevices()" type="checkbox"
                                @if ($user->allow_multiple_device) checked="checked" @endif name="select" />
                            <span></span>
                        </label>
                    </span>
                </td>
            </tr>

            @if(auth()->user()->hasAnyRole(['Super Admin']))
                <tr>
                    <td style="width: 25%;">
                        <span class="text-muted">
                            Use Cost Of Sales:
                        </span>
                    </td>
                    <td>
                        <span class="switch switch-primary">
                            <label>
                                <input wire:click="toggleUseCostOfSales()" type="checkbox"
                                    @if ($user->use_cost_of_sales) checked="checked" @endif name="select" />
                                <span></span>
                            </label>
                        </span>
                    </td>
                </tr>
            @endif

            @if(auth()->user()->hasAnyRole(['Super Admin', 'Approver']))
                <tr>
                    <td style="width: 25%;">
                        <span class="text-muted">
                            Suspended:
                        </span>
                    </td>
                    <td>
                        @if($user->id != auth()->user()->id && !$user->hasAnyRole(['Super Admin']))
                            <span class="switch switch-primary">
                                <label>
                                    <input wire:click="updateUserIsSuspended({{ $user->id }})" type="checkbox"
                                        @if ($user->is_suspended) checked="checked" @endif name="select" />
                                    <span></span>
                                </label>
                            </span>
                        @endif
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>
