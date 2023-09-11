<?php

namespace App\Traits;

use App\Models\AccountTitle;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\User;

// Todo: Remove this trait
trait FirestoreTrait
{
    protected $firestore;

    public function __construct()
    {
    }

    public function updateAppDiscountInFirestore($appDiscount)
    {
        // $firestoreDatabase = $this->firestore->database();
        // $queryName = strtolower(trim($appDiscount->name));
        // $myAppDiscount = [
        //     "id" => $appDiscount->id,
        //     "query_name" => $queryName,
        //     "name" => $appDiscount->name,
        //     "discount" => $appDiscount->discount,
        //     "is_percentage" => $appDiscount->is_percentage,
        //     "type" => $appDiscount->type,
        // ];

        // $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/discounts')->document($appDiscount->id)->set($myAppDiscount);
    }

    public function updateServiceChargeInFirestore($serviceCharge)
    {
        // $firestoreDatabase = $this->firestore->database();
        // $queryName = strtolower(trim($serviceCharge->name));
        // $myServiceCharge = [
        //     "id" => $serviceCharge->id,
        //     "query_name" => $queryName,
        //     "name" => $serviceCharge->name,
        //     "rate" => $serviceCharge->rate,
        //     "is_default" => $serviceCharge->is_default,
        // ];

        // $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/service-charges')->document($serviceCharge->id)->set($myServiceCharge);
    }

    public function updateCustomerInFirestore($customer)
    {
        // $firestoreDatabase = $this->firestore->database();

        // $discounts = [];

        // $queryName = strtolower(trim($customer->customer_name));

        // foreach ($customer->customerDiscounts as $customerDiscount) {
        //     array_push($discounts, [
        //         "id" => $customerDiscount->id,
        //         "discount" => $customerDiscount->discount,
        //         "is_percentage" => $customerDiscount->is_percentage,
        //         "notes" => $customerDiscount->notes
        //     ]);
        // }

        // $myCustomer = [
        //     "id" => $customer->id,
        //     "query_name" => $queryName,
        //     "name" => $customer->personnel_name,
        //     "contact_number" => $customer->contact_number,
        //     "email" => $customer->email,
        //     "credit_limit" => $customer->credit_limit,
        //     "discounts" => $discounts
        // ];

        // $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/customers')->document($customer->id)->set($myCustomer);
    }

    public function updateTableListInFirestore($table)
    {
        // $firestoreDatabase = $this->firestore->database();
        // $queryName = strtolower(trim($table->name));
        // $myTable = [
        //     "id" => $table->id,
        //     "query_name" => $queryName,
        //     "name" => $table->name,
        // ];

        // $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/tables')->document($table->id)->set($myTable);
    }

    public function deleteTableListInFirestore($table)
    {
        // $firestoreDatabase = $this->firestore->database();

        // $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/tables')->document($table->id)->delete();
    }

    public function updateReasonInFirestore($reason)
    {
        // $firestoreDatabase = $this->firestore->database();
        // $myReason = [
        //     "id" => $reason->id,
        //     "title" => $reason->title,
        // ];

        // $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/reasons')->document($reason->id)->set($myReason);
    }

    public function deleteReasonInFirestore($reason)
    {
        // $firestoreDatabase = $this->firestore->database();

        // $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/reasons')->document($reason->id)->delete();
    }

    public function deleteAppDiscountInFirestore($appDiscount)
    {
        // $firestoreDatabase = $this->firestore->database();

        // $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/discounts')->document($appDiscount->id)->delete();
    }

    public function deleteServiceChargeInFirestore($serviceCharge)
    {
        // $firestoreDatabase = $this->firestore->database();

        // $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/service-charges')->document($serviceCharge->id)->delete();
    }

    public function updateUserInFirestore(User $user)
    {
        // $userFirestore = [
        //     'id' => $user->id,
        //     'name' => $user->name,
        //     'email' => $user->email,
        //     'roles' => $user->roles->map->only(['id', 'name'])->toJson(),
        // ];

        // $this->firestore->database()
        //     ->collection('sprintydigital/' . env('BUSINESS_CODE') . '/users')
        //     ->document($user->id)->set($userFirestore);
    }

    public function deleteUserInFirestore(User $user)
    {
        // $this->firestore->database()
        //     ->collection('sprintydigital/' . env('BUSINESS_CODE') . '/users')
        //     ->document($user->id)->delete();
    }

    /**
     * Update Supplier in Firestore
     *
     * @param Supplier $supplier
     * @return void
     */
    public function updateSupplierInFirestore(Supplier $supplier)
    {
        // $firestoreDatabase = $this->firestore->database();
        // $queryName = strtolower(trim($supplier->name));

        // $mySupplier = [
        //     "id" => $supplier->id,
        //     "query_name" => $queryName,
        //     "name" => $supplier->name,
        //     "email" => $supplier->email,
        //     "address" => $supplier->address,
        //     "contact_number" => $supplier->contacts,
        // ];

        // $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/suppliers')->document($supplier->id)->set($mySupplier);
    }

    /**
     * Delete Supplier in Firestore
     *
     * @param Supplier $supplier
     * @return void
     */
    public function deleteSupplierInFirestore(Supplier $supplier)
    {
        // $this->firestore->database()
        //     ->collection('sprintydigital/' . env('BUSINESS_CODE') . '/suppliers')
        //     ->document($supplier->id)->delete();
    }

    /**
     * Update Account Title in Firestore
     *
     * @param AccountTitle $accountTitle
     * @return void
     */
    public function updateAccountTitleInFirestore(AccountTitle $accountTitle)
    {
        // $firestoreDatabase = $this->firestore->database();
        // $queryName = strtolower(trim($accountTitle->name));

        // $myAccountTitle = [
        //     "id" => $accountTitle->id,
        //     "query_name" => $queryName,
        //     "name" => $accountTitle->name,
        // ];

        // $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/account-titles')->document($accountTitle->id)->set($myAccountTitle);
    }

    /**
     * Delete Account Title in Firestore
     *
     * @param AccountTitle $accountTitle
     * @return void
     */
    public function deleteAccountTitleInFirestore(AccountTitle $accountTitle)
    {
        // $this->firestore->database()
        //     ->collection('sprintydigital/' . env('BUSINESS_CODE') . '/account-titles')
        //     ->document($accountTitle->id)->delete();
    }

    /**
     * Update Category in Firestore.
     *
     * @param Category $category
     * @return void
     */
    public function updateCategoryInFirestore(Category $category)
    {
        // $firestoreDatabase = $this->firestore->database();
        // $queryName = strtolower(trim($category->name));

        // $myCategory = [
        //     "id" => $category->id,
        //     "query_name" => $queryName,
        //     "name" => $category->name,
        //     "image" => $category->image ?? null,
        // ];

        // $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/categories')->document($category->id)->set($myCategory);
    }

    /**
     * Delete Category in Firestore.
     *
     * @param Category $category
     * @return void
     */
    public function deleteCategoryInFirestore(Category $category)
    {
        // $this->firestore->database()
        //     ->collection('sprintydigital/' . env('BUSINESS_CODE') . '/categories')
        //     ->document($category->id)->delete();
    }

    public function updateTaskInFirestore($task)
    {
        // $firestoreDatabase = $this->firestore->database();
        // $queryName = strtolower(trim($task->title));
        // $myTask = [
        //     "id" => $task->id,
        //     "query_name" => $queryName,
        //     "name" => $task->title,
        //     "user_id" => $task->user_id,
        //     "due_date" => $task->due_date,
        //     "state" => $task->state,
        //     "notes" => $task->notes,
        // ];

        // $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/tasks')->document($task->id)->set($myTask);
    }

    public function updateTaskItemInFirestore($taskItem)
    {
        // $firestoreDatabase = $this->firestore->database();
        // $queryName = strtolower(trim($taskItem->description));
        // $myTaskItem = [
        //     "id" => $taskItem->id,
        //     "query_name" => $queryName,
        //     "description" => $taskItem->description,
        //     "task_id" => $taskItem->task_id,
        //     "is_state" => $taskItem->is_state,
        //     "remarks" => $taskItem->remarks,
        // ];

        // $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/task-items')->document($taskItem->id)->set($myTaskItem);
    }

    public function deleteTaskInFirestore($task)
    {
        // $firestoreDatabase = $this->firestore->database();

        // $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/tasks')->document($task->id)->delete();
    }

    public function deleteTaskItemInFirestore($taskItem)
    {
        // $firestoreDatabase = $this->firestore->database();

        // $firestoreDatabase->collection('sprintydigital/' . env('BUSINESS_CODE') . '/task-items')->document($taskItem->id)->delete();
    }
}
