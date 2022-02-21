<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Category;
use Kreait\Firebase\Firestore;

class FirebaseCategoryJob extends Command
{
    // Reference: https://firebase-php.readthedocs.io/en/latest/realtime-database.html
	protected $firestore;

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
		$firestoreDatabase = $this->firestore->database();

		$categories = Category::all();
		foreach ($categories as $category) {
			$queryName = strtolower(trim($category->name));
            $myCategory = [
                "id" => $category->id,
                "name" => $category->name,
                "image" => $category->image ?? null,
								"query_name" => $queryName
            ];

            $docRef = $firestoreDatabase->collection('sprintydigital')->document(env('BUSINESS_CODE'))->collection('categories')->document($category->id);
            $snapshot = $docRef->snapshot();
            if (!$snapshot->exists()) {
                $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/categories')->document($category->id)->set($myCategory);
            }
		}

        return  "Categories sync to firebase";
    }
}
