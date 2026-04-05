<?php
namespace App\Services;
use App\Interfaces\CategoryRepositoryInterface;

class CategoryService
{
    protected $repo;

    public function __construct(CategoryRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getAll_with_CategoryMetaField()
    {
        return $this->repo->getAll_with_CategoryMetaField();
    }
    public function findByIdWithItems($id)
    {
        return $this->repo->findByIdWithItems($id);
    }

    // public function getCategoryById($id)
    // {
    //     return $this->repo->findById($id);
    // }
}