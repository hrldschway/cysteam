<?php

namespace App\Http\Livewire\Trucking;

use App\Models\Trucking;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $trucking;

    protected function rules()
    {
        return [
            'trucking.name' => ['bail', 'required'],
            'trucking.details' => ['bail', 'nullable'],
            'trucking.start_at' => ['bail', 'required', 'date'],
            'trucking.end_at' => ['bail', 'required', 'date', 'after_or_equal:trucking.start_at']
        ];
    }

    public function updatedTruckingEndAt()
    {
        $this->validateOnly('trucking.end_at');
    }

    public function mount($truckingId = null)
    {
        $this->trucking = Trucking::findOrNew($truckingId);

        if ($this->trucking->id) {
            $this->trucking->start_at = Carbon::parse($this->trucking->start_at)->format('F j, Y');
            $this->trucking->end_at = Carbon::parse($this->trucking->end_at)->format('F j, Y');
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->trucking->id ?
        'The trucking was successfully updated.' :
        'The trucking was successfully created.';

        $this->trucking->start_at = Carbon::parse($this->trucking->start_at)->format('Y-m-d');
        $this->trucking->end_at = Carbon::parse($this->trucking->end_at)->format('Y-m-d');
        $this->trucking->save();

        redirect()->route('truckings.show', $this->trucking->id);

        $this->closeModal();
        $this->emitTo('trucking.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.trucking.form');
    }
}
