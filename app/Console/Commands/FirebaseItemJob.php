<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Item;

class FirebaseItemJob extends Command
{
    // Reference: https://firebase-php.readthedocs.io/en/latest/realtime-database.html
    
    protected $database;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'firebase:app-items';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create items in firebase relatime database for apps connected';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();

        $this->database = app('firebase.database');
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $items = Item::all();
        $refinedItems = [];
        foreach ($items as $item) {
            array_push(
                $refinedItems,
                [
                        "id" => $item->id,
                        "name" => $item->name,
                        "item_code" => $item->item_code,
                        "box_code" => $item->box_code,
                        "package_code" => $item->package_code,
                        "price" => $item->price,
                        "is_prescribed" => $item->is_prescribed,
                        "quantity" => 0,
                        "created_at" => $item->created_at,
                        "updated_at" => $item->updated_at,
                        "category"=> $item->category ?? null
                    ]
            );
        }
        
        $this->database->getReference('items')->set($refinedItems);

        return "Items sync to firebase";
    }
}
