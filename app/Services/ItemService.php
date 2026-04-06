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
    public function getCatItems(int $categoryId)
    {
        return $this->itemRepository->getCatItems($categoryId);
    }

    public function getItemMetaFields($categoryId, $itemId)
    {
        return $this->itemRepository->getItemMetaFields($categoryId, $itemId);
    }

    public function getItemMetaValues($item, $categoryMetaFieldId)
    {
        return $this->itemRepository->getItemMetaValues($item, $categoryMetaFieldId);
    }

        
           
    //    });
    // }

   
}