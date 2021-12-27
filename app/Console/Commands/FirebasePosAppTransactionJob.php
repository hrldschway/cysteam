<?php

namespace App\Console\Commands;

use App\Enums\CartModule;
use App\Enums\CartPaymentType;
use App\Enums\PosState;
use App\Enums\CartState;
use App\Models\Cart;
use App\Models\CartItem;
use App\Traits\CheckoutTrait;
use Illuminate\Console\Command;
use Kreait\Firebase\Firestore;

class FirebasePosAppTransactionJob extends Command
{
    use CheckoutTrait;
    // Reference: https://firebase-php.readthedocs.io/en/latest/realtime-database.html
    // https://firebase-php.readthedocs.io/en/stable/cloud-firestore.html
    // https://cloud.google.com/php/grpc#macos
    // https://firebase.google.com/docs/firestore/quickstart#php

    protected $database;
    protected $firestore;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'firebase:get-pos-transactions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get failed POS app transaction';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(Firestore $firestore)
    {
        parent::__construct();

        $this->database = app('firebase.database');

        $this->firestore = $firestore;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
		$input = $this->getInput();

		// Todo: need to loop this based on user id
		$userId = $input['user_id'];
        $firestoreDatabase = $this->firestore->database();
        $transactions = $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/counters/'. $userId .'/transactions');
        $query = $transactions->where('state', '=', 'firestore'); // get documents with pic up state only
        $snapshot = $query->documents();

        foreach ($snapshot as $document) {
            if ($document->exists()) {
				$cart = $document->data();
				$cart['state'] = 'completed';
				$cart['trucking_id'] = null;
				$cart['documentId'] = $document->id();

				$result = $this->processCart($cart);
				
				$firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/counters/' . $userId .'/transactions')->document($document->id())->set($cart);
				
            }
        }

        return $userId;
    }

	private function getInput(): array
    {
        return [
            'user_id' => $this->ask('What is user id')
        ];
    }
}
