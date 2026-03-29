<?php
namespace App\Interfaces;

interface ItemRepositoryInterface
{
    public function createItem(array $data);
    public function updateItem(int $id, array $data);
    public function deleteItem(int $id);
    public function getItemById(int $id);
    public function getAllItems();
}

