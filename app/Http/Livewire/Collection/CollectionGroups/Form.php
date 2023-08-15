<?php

namespace App\Http\Livewire\Collection\CollectionGroups;

use App\Models\CollectionGroup;
use App\Models\Customer;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';

    public $customer;
    public $collectionGroup;

    protected function rules()
    {
        return [
            'collectionGroup.name' => ['bail', 'required']
        ];
    }

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteCollectionGroup',
            'updateCollectionGroup'
        ];
    }

    public function mount($customerId, $collectionGroupId = false)
    {
        $this->customer = Customer::find($customerId);
        $this->collectionGroup = CollectionGroup::findOrNew($collectionGroupId);
    }

    public function edit($collectionGroupId)
    {
        $this->alert('warning', 'Update Collection Group', [
            'showConfirmButton' => true,
            'position' => 'center',
            'toast' => false,
            'confirmButtonText' => 'Save',
            'onConfirmed' => 'updateCollectionGroup',
            'showCancelButton' => true,
            'reverseButtons' => true,
            'input' => 'text',
            'inputLabel' => 'Name',
            'inputValue' => object_get(CollectionGroup::find($collectionGroupId), 'name'),
            'allowOutsideClick' => false,
            'timer' => null,
            'data' => ['collectionGroupId' => $collectionGroupId],
        ]);
    }

    public function updateCollectionGroup($data)
    {
        if ($collectionGroup = CollectionGroup::find(Arr::get($data, 'data.collectionGroupId'))) {
            if (Arr::get($data, 'value') != '') {
                $collectionGroup->name = Arr::get($data, 'value');
                $collectionGroup->save();

                $this->emitTo('collection.transaction', 'refresh');
                $this->alert('success', '', [
                    'position' => 'center',
                    'timer' => 3000,
                    'toast' => false,
                    'text' => 'The collection group was successfully updated.',
                ]);
            } else {
                $this->alert('warning', '', [
                    'position' => 'center',
                    'timer' => 3000,
                    'toast' => false,
                    'text' => 'The collection group name can not be empty.',
                    'confirmButtonText' => 'OK',
                    'showConfirmButton' => true
                ]);
            }
        }
    }

    public function done()
    {
        $this->closeModal();
    }

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    public function delete(CollectionGroup $collectionGroup)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Collection Group',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteCollectionGroup',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['collectionGroup' => $collectionGroup->id]
        ]);
    }

    public function deleteCollectionGroup($data)
    {
        if ($collectionGroup = CollectionGroup::find(Arr::get($data, 'data.collectionGroup'))) {
            $collectionGroup->delete();
                
            $this->emitTo('collection.transaction', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The collection group has been deleted.',
            ]);
        }
    }

    public function save()
    {
        $this->validate();

        $this->collectionGroup->customer_id = $this->customer->id;
        $this->collectionGroup->name = $this->collectionGroup->name;
        $this->collectionGroup->save();

        $this->emitTo('collection.collection-groups.form', 'refresh');
        $this->emitTo('collection.transaction', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The collection group was successfullly created.',
        ]);

        $this->collectionGroup->id = null;
        $this->collectionGroup->name = '';
    }

    public function render()
    {
        $collectionGroups = $this->customer->collectionGroups()
            ->orderByDesc('id')->paginate(5);

        return view('livewire.collection.collection-groups.form', 
            compact('collectionGroups'));
    }
}
