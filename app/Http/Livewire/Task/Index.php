<?php

namespace App\Http\Livewire\Task;

use App\Models\Task;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public $search;

    public $isModal = false;

    public $taskId;

    public $users;

    public $selectedUser;

    public $title, $user_id, $due_date, $notes;

    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'title' => ['bail', 'required'],
            'user_id' => ['bail', 'required', 'exists:users,id'],
            'due_date' => ['bail', 'required', 'date'],
            'notes' => ['bail', 'required'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    protected $validationAttributes = [
        'user_id' => 'user'
    ];

    private function resetForm()
    {
        $this->reset([
            'user_id',
            'title',
            'due_date',
            'notes',
            'taskId',
            'users',
            'isButtonEnabled',
            'selectedUser'
        ]);
    }

    public function getUsers()
    {
        $this->dispatchBrowserEvent('load-users');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->getUsers();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;

        if ($this->user_id) {
            $this->dispatchBrowserEvent('reset-selected-user');
        }
        
        $this->resetForm();
    }

    public function openEditModal($taskId)
    {
        $this->reset('isButtonEnabled');

        $task = Task::find($taskId);
        $this->$taskId = $taskId;

        $this->user_id = $task->user_id;
        $this->title = $task->title;
        $this->due_date = $task->due_date;
        $this->notes = $task->notes;

        $user = $task->user;
        $this->selectedUser = $user->name;
        $this->getUsers();

        $this->isModal = true;
    }

    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        $task = Task::updateOrCreate(['id' => $this->taskId], [
            'title' => $validated['title'],
            'user_id' => $validated['user_id'],
            'due_date' => $validated['due_date'],
            'notes' => $validated['notes'],
        ]);

        $task->save();

        session()->flash('message', $this->taskId ? 'Task was updated.' : 'Task was created.');

        $this->isButtonEnabled = false;
        
        $this->closeCreateModal();
    }

    public function confirmDelete($taskId)
    {
        session()->flash('message', 'Task was deleted!');

        Task::find($taskId)->delete();
    }

    public function confirm($taskId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['taskId' => $taskId]);
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $tasks = Task::when($this->search, function($query) {
            $query->where('title', 'LIKE', '%' . $this->search . '%');
        })->paginate();

        return view('livewire.task.index', compact('tasks'));
    }
}
