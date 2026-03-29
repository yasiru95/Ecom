<?php

namespace App\Repositories;

use App\Models\Category;
use App\Interfaces\CategoryRepositoryInterface;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function getAll_with_CategoryMetaField()
    {
        return Category::with('CategoryMetaField')->get();
    }

    public function findById($id)
    {
        return Category::with('CategoryMetaField')->findOrFail($id);
    }
    
}