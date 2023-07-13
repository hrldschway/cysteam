<?php

namespace App\Http\Livewire\Supplier\YearToDate;

use App\Traits\SupplierReportTrait;
use Illuminate\Support\Carbon;
use Livewire\Component;

class Index extends Component
{
    use SupplierReportTrait;

    public $supplierId, $months;
    public $previousYearMonths, $currentYearMonths;

    public function mount($supplierId)
    {
        $this->supplierId = $supplierId;
        $this->months = array_map(fn ($month) => Carbon::create(null, $month)->format('F'), range(1, 12));
    }

    public function render()
    {
        $this->previousYearMonths = $this->getMonthlySalesByPreviousYear($this->supplierId)->values()->all();
        $this->currentYearMonths = $this->getMonthlySalesByCurrentYear($this->supplierId)->values()->all();

        return view('livewire.supplier.year-to-date.index');
    }
}
