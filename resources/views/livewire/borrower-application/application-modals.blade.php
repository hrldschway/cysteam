{{-- Requested Amount Modal --}}
<x-jet-dialog-modal wire:model="requestedAmountModal">
	<x-slot name="title">
		Requested Amount
	</x-slot>

	<x-slot name="content">
		<div class="flex justify-center text-center py-5 overflow-y-auto">
			<div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
				<div class="bg-white mb-5">
					<div class="mb-4">
						<label class="block text-gray-700 text-sm font-bold mb-2">Requested Amount</label>
		
						<input type="text" class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
							placeholder="Enter requested amount" wire:model.lazy="requested_amount">
						@error('requested_amount') <span class="text-red-500">{{ $message }}</span>@enderror
					</div>
				</div>
		
				<div class="bg-white-50 flex justify-end">
					<span class="flex w-auto rounded-md mt-0">
						<button wire:click="closeRequestedAmount()" type="button"
							class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
							Close
						</button>
					</span>
					
					<span class="flex w-auto rounded-md ml-3">
						<button wire:click.prevent="saveRequestedAmount()" type="button"
							class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
							Save
						</button>
					</span>
				</div>
			</div>
		</div>
	</x-slot>
</x-jet-dialog-modal>
{{-- Requested Amount Modal --}}

{{-- Requirement Submitted Modal --}}
<x-jet-dialog-modal wire:model="requirementSubmittedModal">
	<x-slot name="title">
		Requirement Submitted
	</x-slot>

	<x-slot name="content">
		<div class="flex justify-center text-center py-5 overflow-y-auto">
			<div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
				<div class="bg-white mb-5">
					<div class="mb-4">
						<label class="checkbox checkbox-square">
							<input wire:model.lazy="is_requirement_submitted" type="hidden" id="is_requirement_submitted" name="is_requirement_submitted" value="0">
							<input wire:model.lazy="is_requirement_submitted" type="checkbox" id="is_requirement_submitted" name="is_requirement_submitted" value="1">
							<span class="mr-2"></span>
							Mark as requirement submitted
						</label>

						@error('is_requirement_submitted') <span class="text-red-500">{{ $message }}</span>@enderror
					</div>
				</div>
		
				<div class="bg-white-50 flex justify-end">
					<span class="flex w-auto rounded-md mt-0">
						<button wire:click="closeRequirementSubmittedModal()" type="button"
							class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
							Close
						</button>
					</span>
					
					<span class="flex w-auto rounded-md ml-3">
						<button wire:click.prevent="saveRequirementSubmitted()" type="button"
							class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
							Save
						</button>
					</span>
				</div>
			</div>
		</div>
	</x-slot>
</x-jet-dialog-modal>
{{-- Requirement Submitted Modal --}}

{{-- Requirement Reviewed Modal --}}
<x-jet-dialog-modal wire:model="requirementReviewedModal">
	<x-slot name="title">
		Requirement Reviewed
	</x-slot>

	<x-slot name="content">
		<div class="flex justify-center text-center py-5 overflow-y-auto">
			<div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
				<div class="bg-white mb-5">
					<div class="mb-4">
						<label class="checkbox checkbox-square">
							<input wire:model.lazy="is_requirement_reviewed" type="hidden" id="is_requirement_reviewed" name="is_requirement_reviewed" value="0">
							<input wire:model.lazy="is_requirement_reviewed" type="checkbox" id="is_requirement_reviewed" name="is_requirement_reviewed" value="1">
							<span class="mr-2"></span>
							Mark as requirement reviewed
						</label>
						@error('is_requirement_reviewed') <span class="text-red-500">{{ $message }}</span>@enderror
					</div>
				</div>
		
				<div class="bg-white-50 flex justify-end">
					<span class="flex w-auto rounded-md mt-0">
						<button wire:click="closeRequirementReviewedModal()" type="button"
							class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
							Close
						</button>
					</span>
					
					<span class="flex w-auto rounded-md ml-3">
						<button wire:click.prevent="saveRequirementReviewed()" type="button"
							class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
							Save
						</button>
					</span>
				</div>
			</div>
		</div>
	</x-slot>
</x-jet-dialog-modal>
{{-- Requirement Reviewed Modal --}}

{{--Recommended Modal --}}
<x-jet-dialog-modal wire:model="recommendedModal">
	<x-slot name="title">
		Recommended
	</x-slot>

	<x-slot name="content">
		<div class="flex justify-center text-center py-5 overflow-y-auto">
			<div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
				<div class="bg-white mb-5">
					<div class="mb-4">
						<label class="checkbox checkbox-square">
							<input wire:model.lazy="is_recommended" type="hidden" id="is_recommended" name="is_recommended" value="0">
							<input wire:model.lazy="is_recommended" type="checkbox" id="is_recommended" name="is_recommended" value="1">
							<span class="mr-2"></span>
							Mark as recommended
						</label>
						@error('is_recommended') <span class="text-red-500">{{ $message }}</span>@enderror
					</div>

					@if ($is_recommended == 1)
						<div class="mb-4">
							<label class="block text-gray-700 text-sm font-bold mb-2">Recommended Amount</label>
			
							<input type="text" class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
								placeholder="Enter recommended amount" wire:model.lazy="recommended_amount">
							<i class="text-muted text-xs">Requested amount <span class="text-dark-75 font-weight-bold">@money($suggestedAmount ?? 0, 'PHP')</span></i>
							@error('recommended_amount') <span class="text-red-500">{{ $message }}</span>@enderror
						</div>
						<div class="mb-4">
							<label class="block text-gray-700 text-sm font-bold mb-2">Recommendation Message</label>
			
							<textarea wire:model.lazy="recommendation_message"
								class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md" placeholder="Enter recommendation message">
							</textarea>
							@error('recommendation_message') <span class="text-red-500">{{ $message }}</span>@enderror
						</div>
					@endif
				</div>
		
				<div class="bg-white-50 flex justify-end">
					<span class="flex w-auto rounded-md mt-0">
						<button wire:click="closeRecommendedModal()" type="button"
							class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
							Close
						</button>
					</span>
					
					<span class="flex w-auto rounded-md ml-3">
						<button wire:click.prevent="saveRecommended()" type="button"
							class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
							Save
						</button>
					</span>
				</div>
			</div>
		</div>
	</x-slot>
</x-jet-dialog-modal>

<x-jet-dialog-modal wire:model="recommendationMessageModal">
	<x-slot name="title">
		Recommendation Message
	</x-slot>

	<x-slot name="content">
		<div class="flex justify-center text-center py-5 overflow-y-auto">
			<div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
				<div class="bg-white mb-5">
					<span class="text-lg">
						{{ $recommendationMessage }}
					</span>
				</div>
		
				<div class="bg-white-50 flex justify-end">
					<span class="flex w-auto rounded-md mt-0">
						<button wire:click="closeRecommendationModal()" type="button"
							class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
							Close
						</button>
					</span>
				</div>
			</div>
		</div>
	</x-slot>
</x-jet-dialog-modal>
{{--Recommended Modal --}}

{{-- State Modal --}}
<x-jet-dialog-modal wire:model="stateModal">
	<x-slot name="title">
		State
	</x-slot>

	<x-slot name="content">
		<div class="flex justify-center text-center py-5 overflow-y-auto">
			<div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
				<div class="bg-white mb-5">
					<div class="mb-4">
						<label class="block text-gray-700 text-sm font-bold mb-2">Select state</label>
		
						<div wire:ignore class="flex items-center">
							<select wire:model.lazy="state" id="employee"
								class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
								<option value="{{ null }}">Please select a state</option>
								<option value="Rejected">Rejected</option>
								<option value="Approved">Approved</option>
							</select>
						</div>
						@error('state') <span class="text-red-500">{{ $message }}</span> @enderror
					</div>
				</div>
		
				<div class="bg-white-50 flex justify-end">
					<span class="flex w-auto rounded-md mt-0">
						<button wire:click="closeStateModal()" type="button"
							class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
							Close
						</button>
					</span>
					
					<span class="flex w-auto rounded-md ml-3">
						<button wire:click.prevent="saveState()" type="button"
							class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
							Save
						</button>
					</span>
				</div>
			</div>
		</div>
	</x-slot>
</x-jet-dialog-modal>
{{-- State Modal --}}

{{-- Requested Amount Modal --}}
<x-jet-dialog-modal wire:model="approvedAmountModal">
	<x-slot name="title">
		Approved Amount
	</x-slot>

	<x-slot name="content">
		<div class="flex justify-center text-center py-5 overflow-y-auto">
			<div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
				<div class="bg-white mb-5">
					<div class="mb-4">
						<label class="block text-gray-700 text-sm font-bold mb-2">Approved Amount</label>
		
						<input type="text" class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
							placeholder="Enter approved amount" wire:model.lazy="approved_amount">
						@error('approved_amount') <span class="text-red-500">{{ $message }}</span>@enderror
					</div>
				</div>
		
				<div class="bg-white-50 flex justify-end">
					<span class="flex w-auto rounded-md mt-0">
						<button wire:click="closeApprovedAmountModal()" type="button"
							class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
							Close
						</button>
					</span>
					
					<span class="flex w-auto rounded-md ml-3">
						<button wire:click.prevent="saveApprovedAmount()" type="button"
							class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
							Save
						</button>
					</span>
				</div>
			</div>
		</div>
	</x-slot>
</x-jet-dialog-modal>
{{-- Requested Amount Modal --}}

{{-- Released Date Modal --}}
<x-jet-dialog-modal wire:model="releasedDateModal">
	<x-slot name="title">
		Released Date
	</x-slot>

	<x-slot name="content">
		<div class="flex justify-center text-center py-5 overflow-y-auto">
			<div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
				<div class="bg-white mb-5">
					<div class="mb-4">
						<label class="block text-gray-700 text-sm font-bold mb-2">Released Date</label>
		
						<input type="date" class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
							placeholder="Enter approved amount" wire:model.lazy="released_date">
						@error('released_date') <span class="text-red-500">{{ $message }}</span>@enderror
					</div>
				</div>
		
				<div class="bg-white-50 flex justify-end">
					<span class="flex w-auto rounded-md mt-0">
						<button wire:click="closeReleasedDateModal()" type="button"
							class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
							Close
						</button>
					</span>
					
					<span class="flex w-auto rounded-md ml-3">
						<button wire:click.prevent="saveReleasedDate()" type="button"
							class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
							Save
						</button>
					</span>
				</div>
			</div>
		</div>
	</x-slot>
</x-jet-dialog-modal>
{{-- Released Date Modal --}}

{{-- Received Date Modal --}}
<x-jet-dialog-modal wire:model="receivedDateModal">
	<x-slot name="title">
		Received Date
	</x-slot>

	<x-slot name="content">
		<div class="flex justify-center text-center py-5 overflow-y-auto">
			<div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
				<div class="bg-white mb-5">
					<div class="mb-4">
						<label class="block text-gray-700 text-sm font-bold mb-2">Received Date</label>
		
						<input type="date" class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
							placeholder="Enter approved amount" wire:model.lazy="received_date">
						@error('received_date') <span class="text-red-500">{{ $message }}</span>@enderror
					</div>
				</div>
		
				<div class="bg-white-50 flex justify-end">
					<span class="flex w-auto rounded-md mt-0">
						<button wire:click="closeReceivedDateModal()" type="button"
							class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
							Close
						</button>
					</span>
					
					<span class="flex w-auto rounded-md ml-3">
						<button wire:click.prevent="saveReceivedDate()" type="button"
							class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
							Save
						</button>
					</span>
				</div>
			</div>
		</div>
	</x-slot>
</x-jet-dialog-modal>
{{-- Received Date Modal --}}