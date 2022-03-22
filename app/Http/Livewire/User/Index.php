<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public $isModal = false;

    public $userId;

    public $name, $email, $password;

    protected function rules()
    {
        return [
            'name' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6']
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->userId = '';
    }

    public function store()
    {
        $validated = $this->validate();

        User::updateOrCreate(['id' => $this->userId], [
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password)
        ]);

        session()->flash('message', $this->userId ? 'User was updated.' : 'User was created.');

        $this->resetForm();
        
        $this->closeCreateModal();
    }

    public function openCreateModal()
    {
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->resetForm();

        $this->isModal = false;    
    }

    public function openEditModal($userId)
    {
        $user = User::find($userId);
        $this->userId = $userId;

        $this->name = $user->name;
        $this->email = $user->email;
        $this->password = $user->password;

        $this->isModal = true;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    } 

    public function confirmDelete($userId)
    {
        session()->flash('message', 'User was deleted!');

        User::find($userId)->delete();
    }

    public function confirm($userId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['userId' => $userId]);
    }

    public function render()
    {
        $users = User::searchUsers($this->search)->orderBy('name')->paginate(15);

        return view('livewire.user.index', compact('users'));
    }
}
