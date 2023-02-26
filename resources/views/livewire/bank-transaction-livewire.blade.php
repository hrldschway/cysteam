<div>
    <h1 class="text-3xl mb-8">Bank Transactions</h1>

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
					<label for="bank_date" class="form-label">Bank Date</label>
					<input wire:model.defer="bank_date" type="date" class="form-control" id="bank_date">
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

        <table class="table-auto w-full">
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

        <div class="mt-4">
            <p class="font-bold">Current Balance: {{ $balance }}</p>
            <p class="text-sm text-gray-500">(Balance calculated by summing all debited transactions and subtracting all credited transactions)</p>
        </div>
    </div>
</div>
