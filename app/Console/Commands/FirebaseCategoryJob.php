<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Category;

class FirebaseCategoryJob extends Command
{
    // Reference: https://firebase-php.readthedocs.io/en/latest/realtime-database.html
    
    protected $database;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'firebase:app-categories';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create categories in firebase relatime database for apps connected';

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
        $categories = Category::all();
        $refinedCategories = [];
        foreach ($categories as $category) {
            array_push(
                $refinedCategories,
                [
					"id" => $category->id,
					"name" => $category->name,
					"created_at" => $category->created_at,
					"updated_at" => $category->updated_at,
				]
            );
        }
        
        $this->database->getReference('categories')->set($refinedCategories);
		
        return  "Categories sync to firebase";
    }
}
