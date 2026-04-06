<?php
namespace App\Repositories;
use App\Interfaces\ItemRepositoryInterface;
use App\Models\CategoryMetaField;
use App\Models\Item;
use App\Models\ItemMetaFields;

class ItemRepository implements ItemRepositoryInterface
{
    public function getItemMetaFields($categoryId, $itemId)
    {
        return Item::where('category_id', $categoryId)
            ->where('id', $itemId)
            ->with(['ItemMetaFields.categoryMetaField'])
            ->firstOrFail()
            ->ItemMetaFields;
    }

    public function getItemMetaValues($item, $categoryMetaFieldId)
    {
        return ItemMetaFields::where('category_meta_field_id', $categoryMetaFieldId)->where('item_id', $item)
      
            ->with('categoryMetaField', 'item')
            ->get();
    }

    public function getCatItems(int $categoryId)
    {
        return Item::where('category_id', $categoryId)->with('CategoryMetaFields')->get();
    }

    public function createItem(array $data)
    {
        return Item::create($data);
    }

    public function updateItem(int $id, array $data)
    {
        $item = Item::findOrFail($id);
        $item->update($data);
        return $item;
    }

    public function deleteItem(int $id)
    {
        $item = Item::findOrFail($id);
        return $item->delete();
    }

    public function getItemById(int $id)
    {
        return Item::with('metaValues')->findOrFail($id);
    }

    public function getAllItems()
    {
        return Item::with('metaValues')->get();
    }

 
}