<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CategoryResource extends ResourceCollection
{
    const API_VERSION = 'v1';

    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'api_meta' => [
                'version' => self::API_VERSION,
                'timestamp' => now()->toISOString(),
                'status' => 'success',
                'author' => 'Yasiru',
                'total' => $this->collection->count()
            ],
            // 'data' => $this->collection
            'data' => $this->collection->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'description' => $category->description,
                    'cat_meta_fields_count' => $category->CategoryMetaField->count(),
                    'cat_meta_fields' => $category->CategoryMetaField->map(function ($metaField) {
                        return [
                            'id' => $metaField->id,
                            'name' => $metaField->name,
                            'type' => $metaField->type,
                        ];
                    }),
                ];
            }),
        ];
    }
}
