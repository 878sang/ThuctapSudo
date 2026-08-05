<?php

namespace App\Services;

use App\Services\BaseService;
use App\Services\Interfaces\ProductServiceInterface;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Product;
use Illuminate\Validation\ValidationException;
use Override;

/**
 * @property ProductRepositoryInterface $repository
 */
class ProductService extends BaseService implements ProductServiceInterface
{
    public function __construct(ProductRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
    public function getFilteredProducts(Request $request, int $perPage = 10)
    {
        $filters = $request->only(['category', 'status', 'brand', 'sort', 'search', 'action']);
        return $this->repository->getFilteredProducts($filters, $perPage);
    }
    public function deleteByCategoryId(int $categoryId)
    {
        return $this->repository->deleteByCategoryId($categoryId);
    }
    public function moveProductsToNewCategory(int $oldCategoryId, int $newCategoryId)
    {
        return $this->repository->moveProductsToNewCategory($oldCategoryId, $newCategoryId);
    }
    public function getProductsByCategory(int $categoryId)
    {
        return $this->repository->getProductsByCategory($categoryId);
    }
    public function getProductsByBrand(int $brandId, int $id, int $limit = 6)
    {
        return $this->repository->getProductsByBrand($brandId, $id, $limit);
    }
    public function findBySlug(string $slug, array $relations = [])
    {
        return $this->repository->findBySlug($slug, $relations);
    }
    public function generateSlug(string $name): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;
        while ($this->repository->where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }
        return $slug;
    }
    protected function validatePublish(array &$data, ?Product $product = null, $avatarName = null)
    {
        if (request()->status == Product::STATUS_ACTIVE) {
            if (($data['stock'] ?? $product->stock) <= 0) {
                throw ValidationException::withMessages([
                    'stock' => 'Không thể xuất bản sản phẩm khi hết hàng.'
                ]);
            }
            if ($avatarName == null && request()->hasFile('thumbnail') == null) {
                throw ValidationException::withMessages([
                    'thumbnail' => 'Không thể xuất bản sản phẩm khi chưa có ảnh đại diện.'
                ]);
            }
            $data['published_at'] = now()->toDateTimeString();
        }
    }
    #[Override]
    public function create(array $data)
    {
        $data['featured'] = isset($data['featured']) ? 1 : 0;
        $data['slug'] = $this->generateSlug($data['name']);
        $this->validatePublish($data);
        $data['thumbnail'] = $this->uploadFile(request(), 'thumbnail', 'images');
        $data['gallery'] = $this->uploadMultipleFiles(request(), 'gallery', 'products', $product->gallery ?? []);
        $product = parent::create($data);
        $this->syncSpecifications($product, request()->input('specs', []));
        return $product;
    }
    #[Override]
    public function update(array $data, int $id)
    {
        $data['featured'] = isset($data['featured']) ? 1 : 0;
        $product = $this->repository->findOrFail($id);
        $this->validatePublish($data, $product, $product->thumbnail);
        $data['thumbnail'] = $this->uploadFile(request(), 'thumbnail', 'images', $product->thumbnail);
        $data['gallery'] = $this->uploadMultipleFiles(request(), 'gallery', 'products', $product->gallery ?? []);
        $data['slug'] = $this->generateSlug($data['name']);
        $result = parent::update($data, $id);
        $this->syncSpecifications($product, request()->input('specs', []));
        return $result;
    }

    protected function syncSpecifications(Product $product, array $specsData)
    {
        $syncData = [];
        foreach ($specsData as $spec) {
            if (!empty($spec['name']) && !empty($spec['value'])) {
                $specification = \App\Models\Specification::firstOrCreate([
                    'name' => trim($spec['name'])
                ]);
                $syncData[$specification->id] = ['value' => trim($spec['value'])];
            }
        }
        $product->specifications()->sync($syncData);
    }
    #[Override]
    public function delete(int $id, array $options = [])
    {
        $data = $this->repository->withTrashed($id);
        if ($data->deleted_at) {
            $this->repository->forceDelete($id);
            return redirect()->route('admin.products.index')->with('success', 'Xóa sản phẩm vĩnh viễn thành công!');
        }
        return parent::delete($id);
    }
    public function getFlashSaleProducts(int $limit = 8)
    {
        return $this->repository->getFlashSaleProducts($limit);
    }
    public function getLatestActiveProducts(int $limit = 20)
    {
        return $this->repository->getLatestActiveProducts($limit);
    }
}
