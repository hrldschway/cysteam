<?php

namespace App\Jobs;

use App\Events\ExportCompleted;
use App\Events\ExportFailed;
use App\Exports\ItemsExport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Request;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Maatwebsite\Excel\Facades\Excel;

class ExportItemsJob implements ShouldQueue
{
  use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

  public $timeout = 3600;
  public $tries = 3;

  protected $userId;
  protected $requestData;
  protected $brand;
  protected $section;
  protected $category;
  protected $selectedType;
  protected $fileName;

  /**
   * Create a new job instance.
   *
   * @return void
   */
  public function __construct($userId, array $requestData, $brand = 'All', $section = 'All', $category = 'All', $selectedType = 'All')
  {
    $this->userId = $userId;
    $this->requestData = $requestData;
    $this->brand = $brand;
    $this->section = $section;
    $this->category = $category;
    $this->selectedType = $selectedType;
    $this->fileName = 'items_export_' . now()->format('Y_m_d_H_i_s') . '_' . $userId . '.xlsx';
  }

  /**
   * Execute the job.
   *
   * @return void
   */
  public function handle()
  {
    try {
      Storage::makeDirectory('exports/items');

      $request = new Request($this->requestData);
      $export = new ItemsExport($request, $this->brand, $this->section, $this->category, $this->selectedType);

      Excel::store($export, 'exports/items/' . $this->fileName);

      try {
        $ttl = (int) config('export.signed_url_ttl', 10);
        $signedUrl = URL::temporarySignedRoute(
          'exports.download',
          now()->addMinutes(max($ttl, 1)),
          ['fileName' => $this->fileName]
        );

        event(new ExportCompleted(
          (int) $this->userId,
          $this->fileName,
          'Items Export',
          $signedUrl
        ));
        Log::info('ExportCompleted event dispatched', [
          'user_id' => $this->userId,
          'file' => $this->fileName,
        ]);
      } catch (\Throwable $broadcastError) {
        Log::warning('Export completed but broadcasting failed: ' . $broadcastError->getMessage(), [
          'user_id' => $this->userId,
          'file' => $this->fileName,
        ]);
      }
    } catch (\Exception $e) {
      Log::error('Export failed for user ' . $this->userId . ': ' . $e->getMessage());

      try {
        event(new ExportFailed(
          (int) $this->userId,
          'Items Export Failed',
          'The items export did not complete successfully.',
          config('app.debug') ? $e->getMessage() : null
        ));
      } catch (\Throwable $broadcastFail) {
        Log::warning('Failed to broadcast ExportFailed event: ' . $broadcastFail->getMessage(), [
          'user_id' => $this->userId,
          'file' => $this->fileName,
        ]);
      }
      throw $e;
    }
  }

  /**
   * The job failed to process.
   *
   * @param  \Exception  $exception
   * @return void
   */
  public function failed(\Exception $exception)
  {
    Log::error('Items export job failed for user ' . $this->userId . ': ' . $exception->getMessage());
    try {
      event(new ExportFailed(
        (int) $this->userId,
        'Items Export Failed',
        'The items export job failed.',
        config('app.debug') ? $exception->getMessage() : null
      ));
    } catch (\Throwable $broadcastFail) {
      Log::warning('Failed to broadcast ExportFailed (failed handler): ' . $broadcastFail->getMessage(), [
        'user_id' => $this->userId,
        'file' => $this->fileName ?? null,
      ]);
    }
  }
}
