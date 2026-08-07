<?php

namespace App\Repositories\Interfaces;

interface ProductRepositoryInterface extends BaseRepositoryInterface
{
    public function getFilteredProducts(array $filters, int $perPage = 10);
    public function deleteByCategoryId(int $categoryId);
    public function moveProductsToNewCategory(int $oldCategoryId, int $newCategoryId);
    public function getProductsByCategory(int $categoryId);
    public function getProductsByBrand(int $brandId, int $id, int $limit = 6);
    public function incrementStock(int $id, int $quantity): bool;
    public function decrementStock(int $id, int $quantity): bool;
    public function findBySlug(string $slug, array $relations = []);
    public function getFlashSaleProducts(int $limit = 8);
    public function getLatestActiveProducts(int $limit = 20);
    public function getInStockProducts();
}
