<?php

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function __construct(Product $product)
    {
        $this->model = $product;
    }
    public function getFilteredProducts(array $filters, int $perPage = 10)
    {
        $query = $this->model->query()->with('category', 'brand')->withAvg('reviews', 'rating')->withCount('reviews');
        if (isset($filters['category']) && $filters['category'] !== 'all') {
            $query->ofCategory($filters['category']);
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
        return $this->model->where('category_id', $categoryId)->withAvg('reviews', 'rating')->withCount('reviews')->get();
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
            ->active()
            ->latest()
            ->take($limit)
            ->get();
    }
}
