<?php

namespace App\Http\Livewire\Tables;

use App\Models\Table;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $isModal = false;

    public $tableId ;

    public $name;

    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'name' => ['required', 'unique:tables,name,' . $this->tableId],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset(['name', 'tableId', 'isButtonEnabled']);
    }

    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        Table::updateOrCreate(['id' => $this->tableId], [
            'name' => $validated['name'],
        ]);

        session()->flash('message', $this->tableId ? 'Table was updated.' : 'Table was created.');

        $this->isButtonEnabled = false;
        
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

    public function openEditModal($tableId)
    {
        $this->reset('isButtonEnabled');

        $table = Table::find($tableId);
        $this->tableId = $tableId;

        $this->name = $table->name;

        $this->isModal = true;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($tableId)
    {
        session()->flash('message', 'Table was deleted!');

        Table::find($tableId)->delete();
    }

    public function confirm($tableId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['tableId' => $tableId]);
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function getTables()
    {
        $tables = Table::query();

        if ($this->search) {
            $tables->where('name', 'LIKE', '%' . $this->search . '%');
        }

        return $tables->paginate();
    }

    public function render()
    {
        $tables = $this->getTables();

        return view('livewire.tables.index', compact('tables'));
    }
}
