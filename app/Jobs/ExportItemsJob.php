<?php

namespace App\Jobs;

use App\Events\ExportCompleted;
use App\Exports\ItemsExport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Request;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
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
  protected $selectedState;
  protected $fileName;

  /**
   * Create a new job instance.
   *
   * @return void
   */
  public function __construct($userId, array $requestData, $brand = 'All', $section = 'All', $category = 'All', $selectedState = 'All')
  {
    $this->userId = $userId;
    $this->requestData = $requestData;
    $this->brand = $brand;
    $this->section = $section;
    $this->category = $category;
    $this->selectedState = $selectedState;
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
      // Ensure the exports directory exists
      Storage::makeDirectory('exports');

      // Create a mock request with the serialized data
      $request = new Request($this->requestData);

      // Generate the export
      $export = new ItemsExport($request, $this->brand, $this->section, $this->category, $this->selectedState);

      // Store the file in storage/app/exports
      Excel::store($export, 'exports/items/' . $this->fileName);

      // Fire the export completed event (don't fail the job if broadcasting fails)
      try {
        event(new ExportCompleted(
          $this->userId,
          $this->fileName,
          'Items Export',
          route('exports.download', ['fileName' => $this->fileName])
        ));
      } catch (\Throwable $broadcastError) {
        Log::warning('Export completed but broadcasting failed: ' . $broadcastError->getMessage());
      }
    } catch (\Exception $e) {
      // Log the error and optionally notify the user of failure
      Log::error('Export failed for user ' . $this->userId . ': ' . $e->getMessage());

      // You could fire an ExportFailed event here if needed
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
  }
}
