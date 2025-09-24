<div class="dataTables_wrapper dt-bootstrap4 no-footer">
    <div class="table-responsive">
        @if ($histories->isNotEmpty())
            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" 
                    style="margin-top: 0 !important; margin-bottom: 0 !important;">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Amount</th>
                        <th class="text-right">Updated by</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($histories as $history)
                        <tr>
                            <td>
                                <span class="text-dark-75 line-height-sm d-block pb-2 text-uppercase">
                                    {{ date('M j, Y h:i:s A', strtotime($history->created_at)) }}
                                </span>
                            </td>
                            <td>
                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                    @if($history->amount)
                                        @money($history->amount, 'PHP')
                                    @else
                                        N/A
                                    @endif
                                </span>
                            </td>
                            <td class="text-right">
                                @if($history->user)
                                    <a href="{{ route('users.show', $history->user_id) }}">
                                        {{ $history->user->name }}
                                    </a>
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if (method_exists($histories, 'links'))
                <div class="d-flex justify-content-center">
                    {{ $histories->links() }}
                </div>
            @endif
        @else
            <div class="w-100 d-flex justify-content-center mt-7">
                <div class="d-flex flex-col align-items-center">
                    <span class="svg-icon svg-icon-primary svg-icon-4x">
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24"/>
                                <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                            </g>
                        </svg>
                    </span>
                    <span class="text-center text-dark mt-3 text-md">There are currently no {{ $type }} histories.</span>
                </div>
            </div>
        @endif
    </div>
</div>