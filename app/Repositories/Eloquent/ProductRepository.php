<?php

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Models\Categories;
use App\Repositories\Interfaces\ProductRepositoryInterface;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function __construct(Product $product)
    {
        $this->model = $product;
    }
    public function getAllCategoryIds(int $categoryId): array
    {
        $ids = [$categoryId];
        $childIds = Categories::where('parent_id', $categoryId)->pluck('id')->toArray();
        foreach ($childIds as $childId) {
            $ids = array_merge($ids, $this->getAllCategoryIds($childId));
        }
        return array_unique($ids);
    }

    public function getFilteredProducts(array $filters, int $perPage = 10)
    {
        $query = $this->model->query()->with('category', 'brand')->withAvg('reviews', 'rating')->withCount('reviews');
        if (isset($filters['category']) && $filters['category'] !== 'all' && $filters['category'] !== '') {
            $catIds = $this->getAllCategoryIds((int)$filters['category']);
            $query->whereIn('category_id', $catIds);
        }
        if (isset($filters['status']) && $filters['status'] !== 'all') {
            $query->filterStatus($filters['status']);
        }
        if (isset($filters['sort'])) {
            if ($filters['sort'] === 'price_asc') {
                $query->orderByPrice('asc');
            } elseif ($filters['sort'] === 'price_desc') {
                $query->orderByPrice('desc');
            } elseif ($filters['sort'] === 'newest') {
                $query->orderBy('created_at', 'desc');
            } elseif (in_array($filters['sort'], ['asc', 'desc'])) {
                if ($filters['sort'] === 'desc') {
                    $query->orderDesc();
                } else {
                    $query->orderAsc();
                }
            }
        }
        if (!empty($filters['search'])) {
            $query->search($filters['search']);
        }

        if (!empty($filters['action'])) {
            $query->filterTrash($filters['action']);
        }
        if (isset($filters['brand']) && $filters['brand'] !== 'all') {
            $query->ofBrand($filters['brand']);
        }
        return $query->paginate($perPage)->withQueryString();
    }
    public function getProductsByCategory(int $categoryId)
    {
        $catIds = $this->getAllCategoryIds($categoryId);
        return $this->model->whereIn('category_id', $catIds)->withAvg('reviews', 'rating')->withCount('reviews')->get();
    }
    public function getProductsByBrand(int $brandId, int $id, int $limit = 6)
    {
        return $this->model->where('brand_id', $brandId)
            ->where('id', '!=', $id)
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->take($limit)
            ->get();
    }
    public function deleteByCategoryId(int $categoryId)
    {
        return $this->model->withTrashed()->where('category_id', $categoryId)->delete();
    }
    public function moveProductsToNewCategory(int $oldCategoryId, int $newCategoryId)
    {
        return $this->model->withTrashed()->where('category_id', $oldCategoryId)->update(['category_id' => $newCategoryId]);
    }
    public function incrementStock(int $id, int $quantity): bool
    {
        $product = $this->model->find($id);
        if ($product) {
            return (bool) $product->increment('stock', $quantity);
        }
        return false;
    }

    public function decrementStock(int $id, int $quantity): bool
    {
        $product = $this->model->find($id);
        if ($product) {
            return (bool) $product->decrement('stock', $quantity);
        }
        return false;
    }

    public function findBySlug(string $slug, array $relations = [])
    {
        return $this->model->with($relations)->where('slug', $slug)->firstOrFail();
    }

    public function getFlashSaleProducts(int $limit = 8)
    {
        $products = $this->model->with(['brand', 'category', 'specifications'])
            ->active()
            ->whereNotNull('sale_price')
            ->where('sale_price', '>', 0)
            ->take($limit)
            ->get();

        if ($products->isEmpty()) {
            $products = $this->model->with(['brand', 'category', 'specifications'])
                ->active()
                ->take($limit)
                ->get();
        }

        return $products;
    }

    public function getLatestActiveProducts(int $limit = 20)
    {
        return $this->model->with(['brand', 'category', 'specifications'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->active()
            ->latest()
            ->take($limit)
            ->get();
    }

    public function getInStockProducts()
    {
        return $this->model->active()
            ->where('stock', '>=', 1)
            ->orderBy('name', 'asc')
            ->get();
    }
}
