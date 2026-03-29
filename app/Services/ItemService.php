<?php
namespace App\Services;
use App\Interfaces\ItemRepositoryInterface;
use Illuminate\Support\Facades\DB;
class ItemService
{
    protected $itemRepository;

    public function __construct(ItemRepositoryInterface $itemRepository)
    {
        $this->itemRepository = $itemRepository;
    }

    public function createItem(array $data)
    {
       DB::transaction(function ($data) {

        $item = $this->itemRepository->createItem($data);
        
           
       });
    }

    // public function updateItem(int $id, array $data)
    // {
    //     return $this->itemRepository->updateItem($id, $data);
    // }

    // public function deleteItem(int $id)
    // {
    //     return $this->itemRepository->deleteItem($id);
    // }

    // public function getItemById(int $id)
    // {
    //     return $this->itemRepository->getItemById($id);
    // }

    // public function getAllItems()
    // {
    //     return $this->itemRepository->getAllItems();
    // }
}