<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryStoreRequest;
use App\Http\Requests\Admin\CategoryUpdateRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Servicses\Admin\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index()
    {
        $categories = $this->categoryService->getAllCategoriesList();
        return view("category.index", compact('categories'));
    }

    /**
     * TODO: Show the form for creating a new category (Web Route)
     */
    public function create()
    {
        $parentCategories = $this->categoryService->getParentCategories();
        return view("admin.categories.create", compact('parentCategories'));
    }

    /**
     * TODO: Store a newly created category (Web Route)
     */
    public function store(CategoryStoreRequest $request)
    {
        $this->categoryService->createCategory($request->validated());
        return redirect()->route('categories.index');
    }


       /**
     * TODO: Show the form for editing the specified category (Web Route)
     */
    public function edit($id)
    {
    $category = $this->categoryService->getCategoryById($id);
    $parentCategories = $this->categoryService->getParentCategories();
    return view("admin.categories.edit", compact('category', 'parentCategories'));
    }

 /**
     * TODO: Update the specified category (Web Route)
     */
    public function update(CategoryUpdateRequest $request, $id)
    {
        $this->categoryService->updateCategory($id, $request->validated());
        return redirect()->route('categories.index');
    }


    /**
     * TODO: Display the specified category (Web Route)
     */
    public function show($id)
    {
        $category = $this->categoryService->getCategoryById($id);
        return view("admin.categories.show",compact('category'));
    }

 

   

    /**
     * TODO: Remove the specified category (Web Route)
     */
    public function destroy($id)
    {
        $this->categoryService->deleteCategory($id);
        return redirect()->route('categories.index');
    }
}
