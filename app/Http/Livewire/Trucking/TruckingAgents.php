<?php

namespace App\Http\Livewire\Trucking;

use App\Models\Employee;
use App\Models\Trucking;
use App\Traits\CustomWithPagination;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class TruckingAgents extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';

    public $pageName = 'agentsPage';

    public $truckingId, $search;

    protected function getListeners()
    {
        return [
            'detachAgent'
        ];
    }

    protected function getTrucking()
    {
        return Trucking::find($this->truckingId);
    }

    protected function getAgentsQuery()
    {
        $trucking = $this->getTrucking();
        $agents = $trucking->employees();
        if ($this->search) {
            $agents = $agents->where('employees.first_name', 'LIKE', '%' . $this->search . '%')
                ->orWhere('middle_name', 'LIKE', '%' . $this->search . '%')
                ->orWhere('last_name', 'LIKE', '%' . $this->search . '%');
        }
        return $agents->orderBy('last_name');
    }

    protected function getPaginatedAgents()
    {
        return $this->getAgentsQuery()->paginate(10, ['*'], 'agentsPage');
    }
    
    public function updatedSearch()
    {
        $this->resetPage('agentsPage');
    }

    public function confirmDetachAgent(Employee $agent)
    {
        $this->alert('warning', 'Detach Agent', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Do you want to detach the agent?',
            'showConfirmButton' => true,
            'onConfirmed' => 'detachAgent',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes',
            'data' => ['agent' => $agent->id]
        ]);
    }

    public function detachAgent($data)
    {
        $trucking = $this->getTrucking();
        try {
            $detachSuccessful = $trucking->employees()->detach($data['data']['agent']);

            if ($detachSuccessful) {
                $this->alert('success', 'Successfully Detached Agent', [
                    'position' => 'center',
                    'timer' => '3000',
                    'toast' => false,
                    'text' => 'The agent has been detached.',
                ]);
            } else {
                $this->alert('error', 'Cannot Detach Agent', [
                    'position' => 'center',
                    'timer' => '3000 ',
                    'toast' => false,
                    'text' => 'Unable to detach agent. The agent does not exist or has been already detached.',
                ]);
            }
        } catch (\Throwable $th) {
            $this->alert('error', 'Something wrong happened.', [
                'position' => 'center',
                'timer' => '',
                'toast' => false,
                'text' => 'Please contact the administrator to help you fix the issue.',
            ]);
        }
    }

    public function mount($truckingId)
    {
        $this->truckingId = $truckingId;
    }

    public function render()
    {
        $trucking = $this->getTrucking();
        $agents = $this->getPaginatedAgents();
        return view('livewire.trucking.trucking-agents', compact('trucking', 'agents'));
    }
}
