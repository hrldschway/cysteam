<?php

namespace App\Http\Livewire\EmployeeCommissions;

use App\Enums\CommissionType;
use Illuminate\Support\Str;
use App\Models\Employee;
use App\Models\EmployeeCommission;
use App\Models\Salesperson;
use App\Models\Team;
use App\Models\User;
use BenSampo\Enum\Rules\EnumValue;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $url;
    public $employeeCommission;
    public $selectedEmployeeName;
    public $oldMonth;

    protected function rules()
    {
        return [
            'employeeCommission.id' => ['bail', 'nullable'],
            'employeeCommission.source_type' => ['bail', 'required'],
            'employeeCommission.source_id' => ['bail', 'required'],
            'employeeCommission.commission_type' => ['bail', 'required', new EnumValue(CommissionType::class)],
            'employeeCommission.description' => ['bail', 'required'],
            'employeeCommission.percentage' => ['bail', 'required', 'numeric'],
            'employeeCommission.target_amount' => ['bail', 'required', 'numeric'],
            'employeeCommission.commission_amount' => ['bail', 'required', 'numeric',
                function ($attribute, $value, $fail) {
                    $targetAmount = $this->employeeCommission->target_amount;
                    if ($value > $targetAmount) {
                        $fail('Commission amount must not be greater than the target amount.');
                    }
                },
            ],
            'employeeCommission.month' => ['bail', 'required', 'date'],
        ];
    }

    public function mount($employeeCommissionId = null)
    {
        $this->employeeCommission = EmployeeCommission::findOrNew($employeeCommissionId);

        if ($this->employeeCommission->id) {
            switch ($this->employeeCommission->source_type) {
                case Employee::class:
                    $employee = Employee::find($this->employeeCommission->source_id);
                    $this->selectedEmployeeName = $employee->full_name;
                    break;
                case User::class:
                    $user = User::find($this->employeeCommission->source_id);
                    $this->selectedEmployeeName = $user->name;
                    break;
                case Team::class:
                    $team = Team::find($this->employeeCommission->source_id);
                    $this->selectedEmployeeName = $team->name;
                    break;
                case Salesperson::class:
                    $salesperson = Salesperson::find($this->employeeCommission->source_id);
                    $this->selectedEmployeeName = $salesperson->user->name;
                    break;
            }
            $this->oldMonth = Carbon::parse($this->employeeCommission->month)->format('F, Y');
        }
    }

    public function updatedEmployeeCommissionSourceType($value)
    {
        $this->url = "/employee-commissions/" . Str::snake(class_basename($value)) . 's';

        $this->dispatchBrowserEvent('render-employee-select');
    }

    public function save()
    {
        $this->validate();

        $statusMessage = 'Employee commission has been created.';
        if ($this->employeeCommission->id) {
            $statusMessage = 'Employee commission has been updated.';
        }

        $this->employeeCommission->created_by = auth()->user()->id;
        $this->employeeCommission->source_type = $this->employeeCommission->source_type;
        $this->employeeCommission->source_id = $this->employeeCommission->source_id;
        $this->employeeCommission->commission_type = $this->employeeCommission->commission_type;
        $this->employeeCommission->description = $this->employeeCommission->description;
        $this->employeeCommission->percentage = $this->employeeCommission->percentage;
        $this->employeeCommission->target_amount = $this->employeeCommission->target_amount;
        $this->employeeCommission->commission_amount = $this->employeeCommission->commission_amount;
        $this->employeeCommission->month = Carbon::parse($this->employeeCommission->month)->format('Y-m-d');
        $this->employeeCommission->save();

        $this->closeModal();
        $this->emitTo('employee-commissions.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.employee-commissions.form');
    }
}
