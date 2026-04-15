<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryCollection;
use App\Http\Resources\CategoryResource;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Nette\Utils\Json;

class CategoryController extends Controller
{

    protected $categoryService;
    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }
 
    public function search($name)
    {
        $categories = $this->categoryService->searchByName($name);
        return new CategoryResource($categories);
    }

    public function index()
    {
        $categories = $this->categoryService->getAll_with_CategoryMetaField();
        return new CategoryResource($categories);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {
        // return response()->json('Store method is not implemented yet');
        $validatedData = $request->validated();
        $category = $this->categoryService->createCategory($validatedData);
        return response()->json([
            'api_version' => 'v1',
            'api_meta' => [
                'version' => 'v1',
                'timestamp' => now()->toISOString(),
                'status' => 'success',
                'author' => 'Yasiru',
            ],
            'data' => $category
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = $this->categoryService->findByIdWithItems($id);
        return response()->json($category);
        // return new CategoryResource(collect([$category]));
    }

    public function getMetaFields($categoryId)
    {
        $metaFields = $this->categoryService->getCategoryMetaFields($categoryId);

        return response()->json([
            'api_version' => 'v1',
            'api_meta' => [
                'version' => 'v1',
                'timestamp' => now()->toISOString(),
                'status' => 'success',
                'author' => 'Yasiru',
                'total' => $metaFields->count()
            ],
            'data' => $metaFields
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
