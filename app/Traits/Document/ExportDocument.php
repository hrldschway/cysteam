<?php

namespace App\Traits\Document;

use App\Enums\DocumentHistoryTypeEnum;
use App\Jobs\NotifyUserOfCompletedDocumentHistoryExport;
use App\Models\DocumentHistory;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

trait ExportDocument
{
  public function generateDocument(string $name, string $type)
  {
    $documentHistory = new DocumentHistory(([
      'name' => $name,
      'type' => $type,
      'is_done' => false
    ]));
    $documentHistory->name = $type . ' (' . Carbon::now()->format('Y-m-d-H-i-s') . ')';
    $documentHistory->save();

    return $documentHistory;
  }
}
