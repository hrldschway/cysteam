<?php

namespace App\Http\Livewire\EmployeeCommissions;

use App\Models\Comment;
use App\Models\Employee;
use App\Models\EmployeeCommission;
use App\Models\Payable;
use App\Models\Salesperson;
use App\Models\Team;
use App\Models\User;
use App\Traits\CustomWithPagination;
use App\Traits\PayableTransactionTrait;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination, PayableTransactionTrait;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
        'selectedSource' => ['except' => 'All']
    ];

    public $search;
    public $selectedSource = 'All';

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteEmployeeCommission',
            'markAsReleased',
            'markAsClosed',
            'markAsLocked'
        ];
    }

    public function mark(EmployeeCommission $employeeCommission)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Mark as Released',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'markAsReleased',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Release',
            'reverseButtons' => true,
            'data' => ['employeeCommission' => $employeeCommission->id]
        ]);
    }

    public function markAsReleased($data)
    {
        $employeeCommission = EmployeeCommission::find(Arr::get($data, 'data.employeeCommission'));
        $employeeCommission->is_released = 1;
        $employeeCommission->save();

        $percentage = floatval(number_format($employeeCommission->actual_amount / $employeeCommission->target_amount * 100, 2));

        if ($percentage >= $employeeCommission->percentage) {
            $employeeAlreadyExists = Payable::where('partner_id', $employeeCommission->id)
                ->where('partner_type', EmployeeCommission::class)->exists();

            if (!$employeeAlreadyExists) {
                $payable = new Payable();
                $payable->partner_id = $employeeCommission->id;
                $payable->partner_type = EmployeeCommission::class;
                $payable->balance = 0;
                $payable->last_payment = 0;
                $payable->save();
            } else {
                $payable = Payable::where('partner_id', $employeeCommission->id)
                    ->where('partner_type', EmployeeCommission::class)->first();
            }

            $this->createPayableTransaction($employeeCommission, $payable->id, $employeeCommission->commission_amount, 'add');

            $employeeCommission->is_closed = 1;
            $employeeCommission->save();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The Employee commission marked as released.',
            ]);
        } else {
            $this->alert('warning', '', [
                'title' => 'Cannot Proceed',
                'position' => 'center',
                'timer' => null,
                'toast' => false,
                'showConfirmButton' => true,
                'confirmButtonText' => 'Ok',
                'text' => 'Make sure that the actual amount reached the given percentage of target amount.',
            ]);
        }
    }

    public function lock(EmployeeCommission $employeeCommission)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Mark as Locked',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'markAsLocked',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Lock',
            'reverseButtons' => true,
            'data' => ['employeeCommission' => $employeeCommission->id]
        ]);
    }

    public function markAsLocked($data)
    {
        $employeeCommission = EmployeeCommission::find(Arr::get($data, 'data.employeeCommission'));
        $employeeCommission->is_locked = 1;
        $employeeCommission->save();

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The Employee commission marked as released.',
        ]);
    }


    public function close(EmployeeCommission $employeeCommission)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Mark as Closed',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'markAsClosed',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Continue',
            'reverseButtons' => true,
            'data' => ['employeeCommission' => $employeeCommission->id]
        ]);
    }

    public function markAsClosed($data)
    {
        $employeeCommission = EmployeeCommission::find(Arr::get($data, 'data.employeeCommission'));
        $employeeCommission->is_closed = 1;
        $employeeCommission->save();

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The Employee commission marked as released.',
        ]);
    }

    public function delete(EmployeeCommission $employeeCommission)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Employee Commission',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteEmployeeCommission',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['employeeCommission' => $employeeCommission->id]
        ]);
    }

    public function deleteEmployeeCommission($data)
    {
        if ($employeeCommission = EmployeeCommission::find(Arr::get($data, 'data.employeeCommission'))) {
            $employeeCommission->delete();

            $employeeCommissionComments = Comment::where('commentable_id', $employeeCommission->id)
                ->where('commentable_type', EmployeeCommission::class)->get();

            foreach ($employeeCommissionComments as $comment) {
                $comment->delete();
            }

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The Employee commission item has been deleted.',
            ]);
        }
    }

    public function fetchData()
    {
        return EmployeeCommission::where(function ($query) {
            return $query->whereHasMorph('source', [User::class, Team::class, Salesperson::class, Employee::class], function ($relationQuery, $morphType) {
                switch ($morphType) {
                    case User::class:
                    case Team::class:
                            $relationQuery->where('name', 'LIKE', '%' . $this->search . '%');
                        break;
                    case Salesperson::class:
                            $relationQuery->whereHas('user', function ($query) {
                                $query->where('name', 'LIKE', '%' . $this->search . '%');
                            });
                        break;
                    case Employee::class:
                            $relationQuery->where(function ($nameQuery) {
                                $nameQuery->where(function ($nameQuery) {
                                    $nameQuery->where('first_name', 'LIKE', '%' . $this->search . '%')
                                        ->orWhere('middle_name', 'LIKE', '%' . $this->search . '%')
                                        ->orWhere('last_name', 'LIKE', '%' . $this->search . '%');
                                });
                            });
                        break;
                }
            });
        })
        ->when($this->selectedSource != 'All', function ($query) {
            $query->where('source_type', $this->selectedSource);
        })
        ->orderByDesc('id')->paginate();
    }

    public function render()
    {
        $employeeCommissions = $this->fetchData();

        return view('livewire.employee-commissions.index', 
            compact('employeeCommissions'));
    }
}
