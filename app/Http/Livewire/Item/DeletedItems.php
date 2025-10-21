<?php

namespace App\Http\Livewire\Item;

use App\Enums\ManagerCodeUsageType;
use App\Models\Item;
use App\Models\ManagerCode;
use App\Traits\ManagerCode\GenerateManagerCodeUsageTrait;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class DeletedItems extends Component
{
    use LivewireAlert, WithPagination, GenerateManagerCodeUsageTrait;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function getDeletedItems()
    {
        return Item::searchItems($this->search)->withTrashed()->with('deletedBy')
            ->whereNotNull('deleted_at')
            ->orderByDesc('deleted_at');
    }
    
    public function confirmRestoreItem(int $itemId)
    {
        $item = Item::withTrashed()->findOrFail($itemId);
        $this->dispatchBrowserEvent('restore-item-password-input', compact('item'));
    }

    public function restoreItem(int $itemId)
    {
        $item = Item::withTrashed()->findOrFail($itemId);
        $item->deleted_at = null;
        $item->deleted_by = null;
        $item->save();
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The item has been successfully restored.',
        ]);
    }

    public function validateUserPassword(int $userId, $attributes = [])
    {
        $validator = Validator::make($attributes, [
            'password' => ['required', function ($attr, $value, $fail) {
                if (!Hash::check($value, object_get(auth()->user(), 'password'))) {
                    $fail('Incorrect password. Please try again.');
                }
            }],
        ], [
            'password.required' => 'Enter your password.',
        ]);
        return $validator->errors()->first();
    }

    public function validateManagerCode($itemId, $data)
    {
        $item = Item::withTrashed()->findOrFail($itemId);

        $managerCode = ManagerCode::where('code', $data['manager_code'])->first();

        // If code does not exist
        if (! $managerCode) {
            return 'Invalid manager code.';
        }

        // If code is already used
        if ($managerCode->is_used) {
            return 'This manager code has already been used.';
        }

        // If code is expired
        if ($managerCode->expires_at <= now()) {
            return 'This manager code has expired.';
        }

        // If everything is valid, proceed with any custom logic
        $this->generateManagerCodeUsage($item, $managerCode, ManagerCodeUsageType::RESTORE);

        return null; // Validation passed
    }

    public function render()
    {
        $deletedItems = $this->getDeletedItems()->paginate();
        $totalDeletedItems = $this->getDeletedItems()->count();

        return view('livewire.item.deleted-items', 
            compact(
                'deletedItems', 
                'totalDeletedItems'
            )
        );
    }
}
