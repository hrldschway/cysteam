<?php

namespace App\Console\Commands;

use App\Models\Supplier;
use App\Traits\FirestoreTrait;
use Illuminate\Console\Command;
use Kreait\Firebase\Firestore;

class SyncSuppliersToFirestore extends Command
{
    protected $firestore;

    use FirestoreTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:suppliers-to-firestore';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync Suppliers to Firestore.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(Firestore $firestore)
    {
        parent::__construct();
        $this->firestore = $firestore;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $suppliers = Supplier::all();

        if ($this->confirm('Sync ' . $suppliers->count() . ' supplier/s to firestore.' . PHP_EOL . 'Do you wish to continue?')) {
            $this->info('Syncing supplier/s to firestore...');

            try {
                $this->withProgressBar($suppliers, function ($supplier) {
                    $this->updateSupplierInFirestore($supplier);
                });
                
                $this->newLine();
                $this->info($suppliers->count() . ' supplier/s are successfully synced to firestore.');
            } catch (\Throwable $th) {
                $this->error('Something went wrong, undoing changes.');
                throw $th;
            }
        }
    }
}
