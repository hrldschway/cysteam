<?php

namespace App\Http\Livewire\DocumentHistories;

use App\Enums\DocumentHistoryTypeEnum;
use App\Models\DocumentHistory;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class DocumentHistoryIndex extends Component
{
    use LivewireAlert;

    public $documentType, $search, $selectedStatus;

    public $statuses = [
        'all' => 'All',
        'pending' => 'Pending',
        'completed' => 'Completed'
    ];

    protected function getDocumentHistoriesQuery()
    {
        $documentHistories = DocumentHistory::where('type', $this->documentType);
        if ($this->search) {
            $documentHistories = $documentHistories->where('name', 'LIKE', $this->search);
        }
        switch ($this->selectedStatus) {
            case $this->statuses['pending']:
                $documentHistories = $documentHistories->where('is_done', false);
                break;
            case $this->statuses['completed']:
                $documentHistories = $documentHistories->where('is_done', true);
                break;
        }
        return $documentHistories->latest();
    }

    protected function getPaginatedDocumentHistories()
    {
        return $this->getDocumentHistoriesQuery()->paginate(15, ['*'], 'documentPage');
    }

    protected function getPendingDocumentHistoryCount()
    {
        return $this->getDocumentHistoriesQuery()
            ->where('is_done', false)->count();
    }

    protected function getCompletedDocumentHistoryCount()
    {
        return $this->getDocumentHistoriesQuery()
            ->where('is_done', true)->count();
    }

    protected function getTotalDocumentHistoryCount()
    {
        return $this->getDocumentHistoriesQuery()->count();
    }

    public function mount(string $documentType)
    {
        $this->documentType = $documentType;
        $this->selectedStatus = $this->statuses['all'];
    }

    public function render()
    {
        $documentHistories = $this->getPaginatedDocumentHistories();
        $completedDocumentHistoryCount = $this->getCompletedDocumentHistoryCount();
        $pendingDocumentHistoryCount = $this->getPendingDocumentHistoryCount();
        $totalDocumentHistoryCount = $this->getTotalDocumentHistoryCount();
        return view('livewire.document-histories.document-history-index', compact(
            'documentHistories',
            'completedDocumentHistoryCount',
            'pendingDocumentHistoryCount',
            'totalDocumentHistoryCount'
        ));
    }
}
