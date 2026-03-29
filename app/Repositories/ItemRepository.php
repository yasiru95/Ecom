<?php
namespace App\Repositories;
use App\Interfaces\ItemRepositoryInterface;
use App\Models\Item;

class ItemRepository implements ItemRepositoryInterface
{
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