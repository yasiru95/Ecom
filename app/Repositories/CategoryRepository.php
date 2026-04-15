<?php

namespace App\Repositories;

use App\Models\Category;
use App\Interfaces\CategoryRepositoryInterface;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function searchByName($name)
    {
        return Category::where('name', 'like', '%' . $name . '%')->get();
    }    

    public function getAll_with_CategoryMetaField()
    {
        return Category::with('CategoryMetaFields')->get();
    }

    public function findByIdWithItems($id)
    {
    return Category::with(['items.CategoryMetaFields', 'CategoryMetaFields'])->findOrFail($id);
    }

    public function getCategoryMetaFields($categoryId)
    {
        return Category::with('CategoryMetaFields')->findOrFail($categoryId);
    }

    public function createCategory(array $data)
    {
        return Category::create(
            [
                'name' => $data['name'],
                'description' => $data['description'],
            ]
        );
    }
}
