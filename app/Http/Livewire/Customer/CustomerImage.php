<?php

namespace App\Http\Livewire\Customer;

use App\Models\Customer;
use App\Models\File;
use Illuminate\Contracts\Pagination\Paginator;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Illuminate\Support\Arr;
use Livewire\Component;

class CustomerImage extends Component
{
    use LivewireAlert;

    public $customerId;

    protected function getListeners()
    {
        return [
            'deleteFile',
            'refresh' => '$refresh'
        ];
    }

    protected function getFiles(): Paginator
    {
        $file = File::where('file_id', $this->customerId)->where('file_type', Customer::class)
            ->whereNull('source_type')->first();
        return $file;
    }

    public function mount($customerId)
    {
        $this->customerId = $customerId;
    }

    public function saveImage($customerId)
    {
        $customer = Customer::find($customerId);
        $customer->image = $customer->file->url;
        $customer->save();
    }

    public function confirmDeleteFile(File $file)
    {
        $this->alert('warning', 'Remove Image', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Are you sure you want to do this. Continue?',
            'confirmButtonText' => 'Remove',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteFile',
            'showCancelButton' => true,
            'onDismissed' => '',
            'data' => ['fileId' => $file->id]
        ]);
    }

    public function deleteFile($data)
    {
        if ($file = File::find(Arr::get($data, 'data.fileId'))) {
            $file->delete();
        }

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The image has been removed.',
        ]);
    }

    public function render()
    {
        $customer = Customer::find($this->customerId);

        return view('livewire.customer.customer-image', compact('customer'));
    }
}
