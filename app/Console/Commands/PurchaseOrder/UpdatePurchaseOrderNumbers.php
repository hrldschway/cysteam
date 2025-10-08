<?php

namespace App\Console\Commands\PurchaseOrder;

use App\Models\PurchaseOrder;
use Illuminate\Console\Command;

class UpdatePurchaseOrderNumbers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'po-number:update {--dry-run : Do not persist changes} {--force : Skip confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recalculate and update PurchaseOrder.purchase_order_no using prefix and zero-padded id (prefix-ID)';

    public function handle()
    {
        $this->info('Starting PurchaseOrder number update...');

        $count = PurchaseOrder::count();

        if ($count === 0) {
            $this->info('No purchase orders found.');
            return 0;
        }

        if (! $this->option('force')) {
            if (! $this->confirm("This will update {$count} purchase orders. Continue?")) {
                $this->info('Aborted.');
                return 1;
            }
        }

        $prefix = (function () {
            if (function_exists('companyDetails')) {
                try {
                    $abbr = companyDetails('abbreviation');
                    return $abbr ? $abbr : 'CYSTM';
                } catch (\Throwable $e) {
                    dd(companyDetails('abbreviation'));
                    return 'CYSTM';
                }
            }

            return 'CYSTM';
        })();

        $bar = $this->output->createProgressBar($count);
        $bar->start();

        PurchaseOrder::orderBy('id')->chunk(100, function ($orders) use ($prefix, $bar) {
            foreach ($orders as $order) {
                $new = $prefix . '-' . str_pad($order->id, 6, '0', STR_PAD_LEFT);

                if ($order->purchase_order_no !== $new) {
                    $this->line("\nUpdating PO #{$order->id} -> {$new}");

                    if (! $this->option('dry-run')) {
                        $order->purchase_order_no = $new;
                        $order->save();
                    }
                }

                $bar->advance();
            }
        });

        $bar->finish();

        $this->line('');
        $this->info('Done.');

        if ($this->option('dry-run')) {
            $this->info('Dry-run mode: no records were changed.');
        }

        return 0;
    }
}
