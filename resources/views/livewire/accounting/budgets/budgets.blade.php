<div>
    <div class="form-group row">
        <div class="col-md-4">
            <input wire:model="search" type="text" class="form-control" placeholder="Search metric...">
        </div>
        <div class="col-md-4">
            <input wire:model="startDate" type="date" class="form-control" placeholder="Start Date...">
        </div>
        <div class="col-md-4">
            <input wire:model="endDate" type="date" class="form-control" placeholder="End Date...">
        </div>
    </div>

    <div wire:loading>
        Loading...
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Metric</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Target Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($budgets as $budget)
                <tr>
                    <td>{{ $budget->metric }}</td>
                    <td>{{ $budget->start_date->format('Y-m-d') }}</td>
                    <td>{{ $budget->end_date->format('Y-m-d') }}</td>
                    <td>{{ $budget->target_amount }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $budgets->links() }}
</div>
