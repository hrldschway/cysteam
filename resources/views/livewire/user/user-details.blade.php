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
        </tbody>
    </table>
</div>
