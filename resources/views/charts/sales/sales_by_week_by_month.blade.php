<div class="card card-custom card-stretch gutter-b p-5">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-borderless table-vertical-center table-head-custom table-head-bg">
                <thead>
                    <tr>
                        <th scope="col">Month</th>
                        <th scope="col">Monday</th>
                        <th scope="col">Tuesday</th>
                        <th scope="col">Wednesday</th>
                        <th scope="col">Thursday</th>
                        <th scope="col">Friday</th>
                        <th scope="col">Saturday</th>
                        <th scope="col">Sunday</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">{{ $currentMonth['month'] }}</th>
                        @foreach ($currentMonth['result'] as $currentMonthRow)
						<td>{{ $currentMonthRow }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th scope="row">{{ $lastMonth['month'] }}</th>
                        @foreach ($lastMonth['result'] as $lastMonthRow)
                            <td>{{ $lastMonthRow }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th scope="row">{{ $last2Months['month'] }}</th>
                        @foreach ($last2Months['result'] as $last2MonthsRow)
						<td>{{ $last2MonthsRow }}</td>
                        @endforeach
                    </tr>
					<tr>
                        <th scope="row">{{ $last3Months['month'] }}</th>
                        @foreach ($last3Months['result'] as $last3Month)
						<td>{{ $last3Month }}</td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
