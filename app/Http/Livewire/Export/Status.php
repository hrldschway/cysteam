<?php

namespace App\Http\Livewire\Export;

use Livewire\Component;

class Status extends Component
{
    public $status = null;
    public $downloadUrl = null;
    public $fileName = null;
    public $error = null;

    protected function getListeners()
    {
        return [
            'exportQueued' => 'onQueued',
            'exportCompleted' => 'onCompleted',
            'exportFailed' => 'onFailed',
        ];
    }

    public function onQueued()
    {
        $this->status = 'queued';
        $this->downloadUrl = null;
        $this->fileName = null;
        $this->error = null;
    }

    public function onCompleted($payload = [])
    {
        $this->status = 'success';
        $this->fileName = $payload['file_name'] ?? 'items.xlsx';
        $this->downloadUrl = $payload['download_url'] ?? null;
        $this->error = null;
    }

    public function onFailed($payload = [])
    {
        $this->status = 'failed';
        $this->downloadUrl = null;
        $this->fileName = $payload['file_name'] ?? null;
        $this->error = $payload['error'] ?? ($payload['message'] ?? 'Export failed unexpectedly.');
    }

    public function dismiss()
    {
        $this->status = null;
        $this->downloadUrl = null;
        $this->fileName = null;
        $this->error = null;
    }

    public function render()
    {
        return view('livewire.export.status');
    }
}
