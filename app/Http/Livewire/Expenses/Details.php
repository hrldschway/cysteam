<?php

namespace App\Http\Livewire\Expenses;

use App\Models\AccountTitle;
use App\Models\Expense;
use App\Models\File;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Details extends Component
{
    use LivewireAlert;

    public $expense;

    public function mount($expenseId)
    {
        $this->expense = Expense::find($expenseId);
    }

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'saveFile',
            'deleteFile'
        ];
    }

    public function edit($fileId)
    {
        $this->alert('warning', 'Update File Name', [
            'showConfirmButton' => true,
            'position' => 'center',
            'toast' => false,
            'showCancelButton' => true,
            'reverseButtons' => true,
            'confirmButtonText' => 'Save',
            'onConfirmed' => 'saveFile',
            'input' => 'text',
            'inputLabel' => 'Amount',
            'inputValue' => object_get(File::find($fileId), 'name'),
            'allowOutsideClick' => false,
            'timer' => null,
            'data' => ['fileId' => $fileId],
        ]);
    }

    public function saveFile($data)
    {
        $file = File::firstOrNew([
            'id' => Arr::get($data, 'data.fileId')
        ]);

        $messageStatus = 'File has been created.';
        if ($file->id) {
            $messageStatus = 'File has been updated.';
        }

        $file->fill([
            'expense_id' => $this->expense->id,
            'name' => Arr::get($data, 'value')
        ]);
        
        $file->save();

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $messageStatus,
        ]);
    }

    public function delete(File $file)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete File',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteFile',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['file' => $file->id]
        ]);
    }

    public function deleteFile($data)
    {
        if ($file = File::find(Arr::get($data, 'data.file'))) {
            $file->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The file has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $accountTitles = AccountTitle::all();

        $supportingFiles = File::select('id', 'name', 'url', 'data')
        ->where('file_id', $this->expense->id)
        ->where('file_type', get_class($this->expense))
        ->get();

        $supportingFiles->map(function ($file) {
            if (is_string($file->data)) {
                $file->data = json_decode($file->data, true);
            } elseif (!is_array($file->data)) {
                $file->data = [];
            }
            return $file;
        });

        return view('livewire.expenses.details', 
            compact(
                'accountTitles',
                'supportingFiles'
            ));
    }
}
