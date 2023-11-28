<?php

namespace App\Traits\Firestore;

use App\Enums\BookingModule;
use App\Enums\ModeOfPayment;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Customer;
use App\Models\Size;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;

trait BookingFirestoreTrait
{
    protected function getCustomer($customerJson)
    {
        if ($customer = Customer::where('id', object_get($customerJson, 'id'))->first()) {
            return $customer;
        }
        throw new Exception('The selected customer doesnt exists in the database.', 404);
    }

    protected function getUser($userJson)
    {
        if (!$userDocumentId = object_get($userJson, 'document_id', false)) {
            throw new Exception("No user document ID supplied. Unable to create booking.", 400);
        }

        if ($user = User::where('document_id', $userDocumentId)->first()) {
            return $user;
        }

        $customer = new User([
            'address' => object_get($userJson, 'address'),
            'contact_number' => object_get($userJson, 'contact_number'),
            'document_id' => $userDocumentId,
            'email' => object_get($userJson, 'email'),
            'personnel_name' => object_get($userJson, 'name'),
            'mode_of_payment' => ModeOfPayment::CASH
        ]);
        $customer->save();
        return $customer;
    }

    public function createBooking($bookingJson)
    {
        $customer = $this->getCustomer(object_get($bookingJson, 'customer'));
        if (object_get($bookingJson, 'documentId', false)) {
            if ($isBookingExisting = Booking::where('document_id', object_get($bookingJson, 'documentId'))->doesntExist()) {
                DB::transaction(function () use ($bookingJson, $customer) {
                    $booking = new Booking([
                        'customer_id' => $customer->id,
                        'document_id' => object_get($bookingJson, 'documentId'),
                        'trucking_id' => object_get($bookingJson, 'trucking_id'),
                        'salesman_id' => object_get($bookingJson->user, 'id'),
                        'is_done' => false,
                        'booking_module' => BookingModule::BOOKING
                    ]);
                    $booking->save();

                    foreach ($bookingItemsJson = object_get($bookingJson, 'items') as $bookingItemJson) {
                        $bookingItem = new BookingItem([
                            'booking_id' => $booking->id,
                            'item_id' => $bookingItemJson->id,
                            'price' => $bookingItemJson->price,
                            'quantity' => $bookingItemJson->quantity,
                            'served_quantity' => $bookingItemJson->quantity,
                        ]);
                        $bookingItem->save();

                        foreach ($bookingItemSizesJson = object_get($bookingItemJson, 'sizes', collect()) as $bookingItemSizeJson) {
                            if ($currentSize = Size::find($bookingItemSizeJson->id)) {
                                $attachedSize = $bookingItem->sizes()->where('sizes.id', $currentSize->id)->first();
                                if ($bookingItemSizeJson->total > 0) {
                                    if ($attachedSize) {
                                        $attachedSize->pivot->total = $bookingItemSizeJson->total;
                                        $attachedSize->pivot->save();
                                    } else {
                                        $bookingItem->sizes()->attach($currentSize, ['total' => $bookingItemSizeJson->total]);
                                    }
                                } elseif ($bookingItemSizeJson->total === 0) {
                                    $bookingItem->sizes()->detach($currentSize);
                                }
                            }
                        }
                    }
                });
                return 'The booking was created.';
            } else {
                return 'The booking already exists.';
            }
        } else {
            return 'No Booking Document ID supplied.';
        }
    }
}
