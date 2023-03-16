<div class="card">
    <div class="pt-3 text-center border-0">
        <h5 class="">
            <span class="font-weight-bolder text-dark">Top 5 Salesperson</span>
        </h5>
    </div>
    <div class="p-2">
        <table class="table border-bottom-0">
            <tbody>
                @foreach ($topSalespersons as $topSalesperson)
                @php
                    $person = App\Models\Salesperson::find($topSalesperson->id);
                @endphp
                <tr class="d-flex align-items-center justify-content-between">
                    <td class="d-flex align-items-center mr-2 border-top-0">
                        <div>
                            <span class="text-md text-dark-75">{{ $person->user->name }}</span>
                        </div>
                    </td>

                    <td class="label label-light label-inline font-weight-bold text-dark-50 font-size-base border-top-0">
                       <div> @money($topSalesperson->carts_total_sales ?? 0, 'PHP')</div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>
