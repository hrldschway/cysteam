<?php

namespace App\Http\Livewire\Supplier\Tabs\UserAccounts;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert;

    public $supplier;

    public function mount($supplierId)
    {
        $this->supplier = Supplier::find($supplierId);
    }

    protected function getUsers()
    {
        return User::whereIn(
            'id',
            DB::table('supplier_user')->select('user_id')
                ->where('supplier_id', $this->supplier->id)
                ->pluck('user_id')
        )
            ->paginate();
    }

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'detachUser'
        ];
    }

    public function getHasUserAttached()
    {
        return User::whereIn(
            'id',
            DB::table('supplier_user')->select('user_id')
                ->where('supplier_id', $this->supplier->id)
                ->pluck('user_id')
        )
            ->exists();
    }

    public function detach(User $user)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'title' => 'Detach User?',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'detachUser',
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'confirmButtonText' => 'Detach',
            'data' => ['userId' => $user->id]
        ]);
    }

    public function detachUser($data)
    {
        if ($supplier = Supplier::find($this->supplier->id)) {
            DB::table('supplier_user')
                ->where('user_id', Arr::get($data, 'data.userId'))
                ->where('supplier_id', $supplier->id)
                ->delete();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => '2000',
                'toast' => false,
                'text' => 'User has been detached.',
            ]);
        }
    }

    public function render()
    {
        $users = $this->getUsers();
        $hasUserAttached = $this->getHasUserAttached();

        return view('livewire.supplier.tabs.user-accounts.index', 
            compact(
                'users',
                'hasUserAttached'
            )
        );
    }
}
