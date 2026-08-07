<?php

namespace App\Repositories\Eloquent;

use App\Models\Categories;
use App\Models\Product;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use Illuminate\Http\Request;

class CategoryRepository extends BaseRepository implements CategoryRepositoryInterface
{
    public function __construct(Categories $category)
    {
        $this->model = $category;
    }
    public function getFilteredCategories(Request $request)
    {
        $categories = $this->model::query();
        if ($request->status == 'active') {
            $categories->active();
        } elseif ($request->status == 'inactive') {
            $categories->inactive();
        } elseif ($request->status == 'trash') {
            $categories->onlyTrashed();
        } else {
            $categories->withTrashed();
        }
        return $categories->paginate(5);
    }
    public function getOtherCategories(int $id)
    {
        return $this->model->where('id', '!=', $id)->get();
    }
    public function getActiveWithChildren()
    {
        return $this->model::active()->whereNull('parent_id')
            ->with(['activeChildren'])
            ->get();
    }
    public function getAllCategoryIds(int $categoryId): array
    {
        $ids = [$categoryId];
        $childIds = $this->model::where('parent_id', $categoryId)->pluck('id')->toArray();
        foreach ($childIds as $childId) {
            $ids = array_merge($ids, $this->getAllCategoryIds($childId));
        }
        return array_unique($ids);
    }

    public function getHomeCategoriesWithProducts(int $limitCategories = 4, int $limitProducts = 5)
    {
        $categories = $this->model::active()
            ->whereNull('parent_id')
            ->with(['activeChildren'])
            ->take($limitCategories)
            ->get();

        foreach ($categories as $category) {
            $catIds = $this->getAllCategoryIds($category->id);

            $products = Product::active()
                ->whereIn('category_id', $catIds)
                ->with(['brand', 'specifications'])
                ->withAvg('reviews', 'rating')
                ->withCount('reviews')
                ->latest()
                ->take($limitProducts)
                ->get();

            $category->setRelation('products', $products);
        }

        return $categories;
    }
}
