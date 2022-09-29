<?php

namespace App\Http\Livewire\Task;

use App\Models\Task;
use App\Models\TaskItem;
use Livewire\Component;
use Livewire\WithPagination;

class TaskItems extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $taskId;

    public $search; 

    public $isModal = false;

    public $taskItemId;

    public $description, $task_id;

    protected function rules()
    {
        return [
            'description' => ['bail', 'required']
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'description',
            'taskItemId'
        ]);
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;
        $this->resetForm();
    }

    public function openEditModal($taskItemId)
    {
        $taskItem = TaskItem::find($taskItemId);
        $this->taskItemId = $taskItemId;

        $this->task_id = $taskItem->task_id;
        $this->description = $taskItem->description;

        $this->isModal = true;
    }

    public function store()
    {
        
        $validated = $this->validate();

        TaskItem::updateOrCreate(['id' => $this->taskItemId], [
            'task_id' => $this->taskId,
            'description' => $this->description
        ]);
        
        session()->flash('message', $this->taskItemId ? 'Task Item was updated.' : 'Task Item was created.');

        $this->closeCreateModal();
    }

    public function confirmDeleteTaskItem($taskItemId)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteTaskItem', ['taskItemId' => $taskItemId]);
    }

    public function confirmDelete($taskItemId)
    {
        session()->flash('message', 'Task Item was deleted!');

        TaskItem::find($taskItemId)->delete();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function mount($taskId)
    {
        $this->taskId = $taskId;
    }

    public function render()
    {
        $task = Task::find($this->taskId);

        $taskItems = $task->taskItems()
            ->when($this->search, function ($query) {
                $query->where('description', 'LIKE', '%' . $this->search . '%');
            })->paginate();

        return view('livewire.task.task-items', compact('taskItems'));
    }
}
