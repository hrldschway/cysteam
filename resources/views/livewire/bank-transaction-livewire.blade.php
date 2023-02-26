<div>
    <h1 class="text-3xl mb-8">Bank Transactions</h1>

	<div class="mt-4 mb-5">
		<p class="font-bold">Current Balance: {{ number_format($balance,2) }}</p>
		<p class="text-sm text-gray-500">(Balance calculated by summing all debited transactions and subtracting all credited transactions)</p>
	</div>

    <div class="mb-8">
        <h2 class="text-xl font-bold mb-4">Add Transaction</h2>

        <form wire:submit.prevent="addTransaction">
            <div class="flex mb-4">
				<div class="mr-4">
					<label for="description" class="block text-gray-700 font-bold mb-2">Description</label>
					<input type="text" id="description" class="shadow appearance-none border rounded w-64 py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" wire:model.lazy="description">
					@error('description') <span class="text-red-500">{{ $message }}</span> @enderror
				</div>
                <div class="mr-4">
                    <label for="amount" class="block text-gray-700 font-bold mb-2">Amount</label>
                    <input type="number" id="amount" name="amount" class="shadow appearance-none border rounded w-64 py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" wire:model.lazy="amount">
                    @error('amount') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>
				<div class="mr-4">
					<label for="bank_date" class="block text-gray-700 font-bold mb-2">Bank Date</label>
					<input wire:model.defer="bank_date" type="date" class="shadow appearance-none border rounded w-64 py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="bank_date">
					@error('bank_date') <div class="text-danger">{{ $message }}</div> @enderror
				</div>
                <div>
                    <label for="type" class="block text-gray-700 font-bold mb-2">Type</label>
                    <select id="type" name="type" class="shadow appearance-none border rounded w-64 py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" wire:model.lazy="type">
                        <option value="credit">Credit</option>
                        <option value="debit">Debit</option>
                    </select>
                    @error('type') <span class="text-red-500">{{ $message }}</span>@enderror
                </div>
            </div>
            <div>
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="addTransaction">
					<span wire:loading wire:target="addTransaction" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <span wire:loading.remove wire:target="addTransaction">Add Transaction</span>
                </button>
            </div>
        </form>
    </div>

    <div>
        <h2 class="text-xl font-bold mb-4">Recent Transactions</h2>

		<div class="relative mb-4">
			<input wire:model.debounce.500ms="search" type="text" class="border rounded w-full py-2 px-3" placeholder="Search Transactions...">
			<div class="absolute top-0 right-0 mt-2 mr-2">
				<i class="fas fa-search text-gray-400"></i>
			</div>
			<div wire:loading class="absolute top-0 right-0 mt-2 mr-2">
				<i class="fas fa-spinner fa-spin text-gray-400"></i>
			</div>
		</div>
		
		<div wire:loading>
			<div class="d-flex justify-content-center">
				<div class="spinner-border text-primary" role="status">
					<span class="visually-hidden"></span>
				</div>
			</div>
		</div>

		@if ($bankTransactions && count($bankTransactions) > 0)
			<div class="table-responsive">
				<table class="table table-bordered w-full">
					<thead>
						<tr>
							<th class="px-4 py-2">Description</th>
							<th class="px-4 py-2">Amount</th>
							<th class="px-4 py-2">Type</th>
							<th class="px-4 py-2">Bank Date</th>
							<th class="px-4 py-2">Created At</th>
							<th class="px-4 py-2">User</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($bankTransactions as $transaction)
							<tr>
								<td class="border px-4 py-2">{{ $transaction->description }}</td>
								<td class="border px-4 py-2">{{ ($transaction->type === 'credit') ? '-' : '+'}} {{ number_format($transaction->amount,2) }}</td>
								<td class="border px-4 py-2">{{ ucfirst($transaction->type) }}</td>
								<td class="border px-4 py-2">{{ $transaction->bank_date->toFormattedDateString() }}</td>
								<td class="border px-4 py-2">{{ $transaction->created_at->toFormattedDateString() }}</td>
								<td class="border px-4 py-2">{{ $transaction->user->name }}</td>
							</tr>
						@endforeach
					</tbody>
				</table>
			</div>

			{{ $bankTransactions->links() }}
		@else
			<div class="empty-screen" style=" display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			height: 200px;
			font-size: 20px;
			color: #666;">
				<i class="fa fa-search" style="font-size: 50px;
				margin-bottom: 20px;"></i>
				<p>No results found.</p>
			</div>
		@endif
    </div>
</div>
