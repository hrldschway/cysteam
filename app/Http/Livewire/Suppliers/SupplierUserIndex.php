<?php

namespace App\Http\Livewire\Suppliers;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class SupplierUserIndex extends Component
{
    use LivewireAlert;

    public $supplierId;

    protected function getUsers()
    {
        return User::whereIn(
            'id',
            DB::table('supplier_user')->select('user_id')
                ->where('supplier_id', $this->supplierId)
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
                ->where('supplier_id', $this->supplierId)
                ->pluck('user_id')
        )
            ->exists();
    }

    public function confirmDetachUser(User $user)
    {
        $this->alert('info', '', [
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
        if ($supplier = Supplier::find($this->supplierId)) {
            DB::table('supplier_user')
                ->where('user_id', Arr::get($data, 'data.userId'))
                ->where('supplier_id', $this->supplierId)
                ->delete();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => '2000',
                'toast' => false,
                'text' => 'User has been detached.',
            ]);
        }
    }

    public function mount($supplierId)
    {
        $this->supplierId = $supplierId;
    }

    public function render()
    {
        $users = $this->getUsers();
        $hasUserAttached = $this->getHasUserAttached();
        return view('livewire.suppliers.supplier-user-index', compact(
            'users',
            'hasUserAttached'
        ));
    }
}
