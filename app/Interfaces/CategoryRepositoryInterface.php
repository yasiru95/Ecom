<?php
namespace App\Interfaces;
namespace App\Interfaces;

interface CategoryRepositoryInterface
{
    public function getAll_with_CategoryMetaField();
    public function findByIdWithItems($id);
    // public function findById($id);
}