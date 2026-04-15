<?php
namespace App\Interfaces;
namespace App\Interfaces;

interface CategoryRepositoryInterface
{
    public function getAll_with_CategoryMetaField();
    public function findByIdWithItems($id);
    public function searchByName($name);
    public function getCategoryMetaFields($categoryId);
    public function createCategory(array $data);
}