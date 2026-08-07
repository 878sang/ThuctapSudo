<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Services\Interfaces\CategoryServiceInterface;
use App\Services\Interfaces\ProductServiceInterface;
use App\Services\Interfaces\BrandServiceInterface;

class HomeController extends Controller
{
    protected CategoryServiceInterface $categoryService;
    protected ProductServiceInterface $productService;
    protected BrandServiceInterface $brandService;

    public function __construct(
        CategoryServiceInterface $categoryService,
        ProductServiceInterface $productService,
        BrandServiceInterface $brandService
    ) {
        $this->categoryService = $categoryService;
        $this->productService = $productService;
        $this->brandService = $brandService;
    }

    public function index()
    {
        $categories = $this->categoryService->getActiveWithChildren();
        $flashSaleProducts = $this->productService->getFlashSaleProducts(8);
        $allProducts = $this->productService->getLatestActiveProducts(20);
        $brands = $this->brandService->getActive();
        $homeCategories = $this->categoryService->getHomeCategoriesWithProducts(4, 5);

        return view('client.home.index', compact(
            'categories',
            'flashSaleProducts',
            'allProducts',
            'brands',
            'homeCategories'
        ));
    }
}
