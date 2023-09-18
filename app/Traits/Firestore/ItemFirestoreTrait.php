<?php

namespace App\Traits\Firestore;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemVariant;
use App\Models\Modifier;
use App\Models\ModifierItem;
use App\Models\SalespersonItem;
use App\Models\Size;
use App\Models\SyncFirestore;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

trait ItemFirestoreTrait
{
	protected function mapItemAttributes(Item $item)
	{
		$relationships = [];
		if ($item->sizes()->exists()) {
			$relationships[] = 'Sizes';
		}
		if ($item->itemVariants()->exists()) {
			$relationships[] = 'Variants';
		}
		if ($item->modifierItems()->exists()) {
			$relationships[] = 'Modifiers';
		}
		return [
			'id' => ['integerValue' => $item->id],
			'query_name' => ['stringValue' => Str::lower(trim(object_get($item, 'name', '')))],
			'name' => ['stringValue' => object_get($item, 'name', '')],
			'description' => ['stringValue' => object_get($item, 'description', '')],
			'item_code' => ['stringValue' => object_get($item, 'item_code', '')],
			'box_code' => ['stringValue' => object_get($item, 'box_code', '')],
			'package_code' => ['stringValue' => object_get($item, 'package_code', '')],
			'unit_of_measurement' => ['stringValue' => object_get($item, 'unit_of_measurement', '')],
			'uom_quantity' => ['doubleValue' => object_get($item, 'uom_quantity', 0)],
			'item_type' => ['stringValue' => object_get($item, 'item_type', '')],
			'width' => ['doubleValue' => object_get($item, 'width', 0)],
			'length' => ['doubleValue' => object_get($item, 'length', 0)],
			'weight' => ['doubleValue' => object_get($item, 'weight', 0)],
			'height' => ['doubleValue' => object_get($item, 'height', 0)],
			'price' => ['doubleValue' => object_get($item, 'price', 0)],
			'price_with_tax' => ['doubleValue' => object_get($item, 'price_with_tax', 0)],
			'category_id' => ['integerValue' => object_get($item, 'category_id', 0)],
			'category_name' => [
				'stringValue' => Category::select('name')
					->where('id', $item->category_id)
					->pluck('name')->first() ?? ''
			],
			'is_display_pos' => ['booleanValue' => object_get($item, 'is_display_pos', false)],
			'is_rewardable' => ['booleanValue' => object_get($item, 'is_rewardable', false)],
			'reward_points' => ['doubleValue' => object_get($item, 'reward_points', 0)],
			"relationships" => [
				"arrayValue" => [
					"values" => array_map(function ($relationship) {
						return ["stringValue" => $relationship];
					}, $relationships)
				]
			],
			'updated_at' => ['stringValue' => (string) object_get($item, 'updated_at', '')],
		];
	}

	protected function mapSizeAttributes(Size $size)
	{
		return [
			'id' => ['integerValue' => $size->id],
			'name' => ['stringValue' => object_get($size, 'name', '')],
			'unit_of_measurement' => ['stringValue' => object_get($size, 'unit_of_measurement', '')],
			'quantity' => ['doubleValue' => object_get($size, 'quantity', 0)]
		];
	}

	protected function mapVariantAttributes(ItemVariant $itemVariant)
	{
		return [
			'id' => ['integerValue' => $itemVariant->id],
			'variant_id' => ['integerValue' => $itemVariant->variant_id],
			'name' => ['stringValue' => object_get($itemVariant->variant, 'name', '')],
			'acronym' => ['stringValue' => object_get($itemVariant->variant, 'acronym', '')],
			'price' => ['doubleValue' => object_get($itemVariant, 'price', 0)],
			'cost' => ['doubleValue' => object_get($itemVariant, 'cost', 0)]
		];
	}

	protected function mapModifierItemAttributes(ModifierItem $modifierItem)
	{
		return [
			'id' => ['integerValue' => $modifierItem->id],
			'modifier_id' => ['integerValue' => object_get($modifierItem, 'modifier_id', 0)],
			'modifier' => ['stringValue' => Modifier::select('name')
				->where('id', $modifierItem->modifier_id)
				->pluck('name')->first() ?? ''],
			'quantity' => ['doubleValue' => object_get($modifierItem, 'quantity', 0)],
			'price' => ['doubleValue' => object_get($modifierItem, 'price', 0)]
		];
	}

	protected function updateItemSizes(Item $item, string $path)
	{
		$itemSizePath = $path . '/' . $item->id . '/sizes';
		foreach ($item->sizes as $size) {
			$sizeFirestoreData = $this->mapSizeAttributes($size);
			$this->firebaseService->patchDocument($itemSizePath, $size->id, $sizeFirestoreData);
		}
	}

	protected function updateItemVariants(Item $item, string $path)
	{
		$itemVariantPath = $path . '/' . $item->Id . '/variants';
		foreach ($item->itemVariants as $itemVariant) {
			$itemVariantData = $this->mapVariantAttributes($itemVariant);
			$this->firebaseService->patchDocument($itemVariantPath, $itemVariant->id, $itemVariantData);
		}
	}

	protected function updateItemModifierItems(Item $item, string $path)
	{
		$itemModifierItemPath = $path . '/' . $item->id . '/modifierItems';
		foreach ($item->modifierItems as $modifierItem) {
			$modifierItemData = $this->mapModifierItemAttributes($modifierItem);
			$this->firebaseService->patchDocument($itemModifierItemPath, $modifierItem->id, $modifierItemData);
		}
	}

	protected function patchItemInFirestore(Item $item, string $path)
	{
		$itemfirestoreData = $this->mapItemAttributes($item);
		$this->firebaseService->patchDocument($path, $item->id, $itemfirestoreData);
		$this->updateItemSizes($item, $path);
		$this->updateItemVariants($item, $path);
	}

	protected function deleteItemInFirestore(Item $item, string $path)
	{
		$this->firebaseService->deleteDocument($path, $item->id);
	}

	protected function getSourceItem(SyncFirestore $syncFirestore)
	{
		switch ($syncFirestore->source_type) {
			case Item::class:
				return $syncFirestore->source;
				break;
			case SalespersonItem::class:
				return Item::find($syncFirestore->source->item_id);
				break;
		}
	}

	public function syncItemInFirestore(SyncFirestore $syncFirestore, string $path)
	{
		if (!$path) {
			return;
		}
		try {
			DB::beginTransaction();
			$sourceItem = $this->getSourceItem($syncFirestore);
			if ($syncFirestore->event === 'create' || $syncFirestore->event === 'update') {
				$this->patchItemInFirestore($sourceItem, $path);
			} else {
				$this->deleteItemInFirestore($sourceItem, $path);
			}
			$syncFirestore->is_sync = true;
			$syncFirestore->save();
			DB::commit();
		} catch (\Throwable $th) {
			DB::rollBack();
			throw ($th);
		}
	}
}
