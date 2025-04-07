<?php

namespace App\Http\Livewire\PrintableTemplates;

use App\Models\PrintableTemplate;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert;

    public $search;
    public $loanId;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deletePrintableTemplate'
        ];
    }

    public function mount($loanId)
    {
        $this->loanId = $loanId;
    }

    public function delete(PrintableTemplate $printableTemplate)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Printable Template',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deletePrintableTemplate',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['printableTemplate' => $printableTemplate->id]
        ]);
    }

    public function deletePrintableTemplate($data)
    {
        if ($printableTemplate = PrintableTemplate::find(Arr::get($data, 'data.printableTemplate'))) {
            $printableTemplate->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The printable template was successfully deleted.'
            ]);
        }
    }

    public function render()
    {
        $printableTemplates = PrintableTemplate::searchPrintableTemplates($this->search)
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.printable-templates.index', 
            compact('printableTemplates'));
    }
}
