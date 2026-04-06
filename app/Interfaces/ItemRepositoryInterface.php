<?php
namespace App\Interfaces;

interface ItemRepositoryInterface
{
    public function getCatItems(int $categoryId);
    public function getItemMetaFields($categoryId, $itemId);
    public function getItemMetaValues($item, $categoryMetaFieldId);
    // public function createItem(array $data);
    // public function updateItem(int $id, array $data);
    // public function deleteItem(int $id);
    // public function getItemById(int $id);
    // public function getAllItems();
}

