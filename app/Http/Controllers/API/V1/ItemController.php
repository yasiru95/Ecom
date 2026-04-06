<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Services\ItemService;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    protected $itemService;
    public function __construct(ItemService $itemService)
    {
        $this->itemService = $itemService;
    }

 

    public function index(int $categoryId)
    {
        $items = $this->itemService->getCatItems($categoryId);
        return response()->json($items);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(int $categoryId)
    {
      
    }

    public function getMetaValues($categoryId, $itemId)
    {
        $metaValues = $this->itemService->getItemMetaFields($categoryId, $itemId);

        return response()->json([
            'api_version' => 'v1',
            'api_meta' => [
                'version' => 'v1',
                'timestamp' => now()->toISOString(),
                'status' => 'success',
                'author' => 'Yasiru',
                'total' => $metaValues->count()
            ],
            'data' => $metaValues->map(function ($metaValue) {
                return [
                    'id' => $metaValue->id,
                    'item_id' => $metaValue->item_id,
                    'category_meta_field_id' => $metaValue->category_meta_field_id,
                    'value' => $metaValue->value,
                    'field_name' => $metaValue->categoryMetaField->name ?? null,
                    'field_type' => $metaValue->categoryMetaField->type ?? null,
                ];
            })
        ]);
    }

    public function getItemMetaValues($item, $catMetaField)
    {
        $metaValues = $this->itemService->getItemMetaValues($item, $catMetaField);

        return response()->json([
            'api_version' => 'v1',
            'api_meta' => [
                'version' => 'v1',
                'timestamp' => now()->toISOString(),
                'status' => 'success',
                'author' => 'Yasiru',
                'total' => $metaValues->count()
            ],
            'data' => $metaValues->map(function ($metaValue) {
                return [
                    'id' => $metaValue->id,
                    'item_id' => $metaValue->item_id,
                    'item_name' => $metaValue->item->name ?? null,
                    'category_meta_field_id' => $metaValue->category_meta_field_id,
                    'value' => $metaValue->value,
                    'field_name' => $metaValue->categoryMetaField->name ?? null,
                    'field_type' => $metaValue->categoryMetaField->type ?? null,
                ];
            })
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
