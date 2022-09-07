<?php

namespace App\Models\Presenters;

trait DocumentHistoryPresenter
{
    public function getDocumentLinkAttribute(): string
    {
        return config('app.url') . $this->file_path;
    }
}
