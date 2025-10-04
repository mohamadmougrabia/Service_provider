<?php

namespace App\Http\Servicses\Admin;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

class CategoryService
{
    
    public function getAllCategoriesList(): Collection
    {
        return Category::with('parent')->get();
    }


    public function getCategoryById(int $id): Category
    {
    return Category::with('parent')->findOrFail($id);
    }


    public function createCategory(array $data): Category
    {
    return Category::create($data);
    }


    public function updateCategory(int $id, array $data): Category
    {
        $category = Category::findOrFail($id);
        $category->update($data);
        return $category;
    }


    public function deleteCategory(int $id): bool
    {
        
        $category = Category::findOrFail($id);
        if ($category->children()->count() > 0) {
            $category->children()->delete();
        }
        return $category->delete();
    }


    public function getParentCategories(): Collection
    {
        return Category::whereNull('parent_id')->get();
    }

    
    public function hasChildren(int $id): bool
    {
    $category = Category::findOrFail($id);
    return $category->children()->count() > 0;
    }

    

    /**
     * TODO: Get categories for API with ordering, filtering, and search
     * This method should handle:
     * - Ordering by name, created_at, etc.
     * - Filtering by parent_id, status, etc.
     * - Searching by name
     * - Pagination
     *
     * @param array $params
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getCategoriesForApi(array $params = [])
    {
        // TODO: Implement this method
        // Parameters might include:
        // - search: string for name search
        // - order_by: field to order by (name, created_at)
        // - order_direction: asc/desc
        // - parent_id: filter by parent
        // - per_page: pagination

        $query = Category::query();
        // Implement filtering, searching, ordering, and pagination based on $params
        return $query->paginate($params['per_page'] ?? 15);
    }
}
