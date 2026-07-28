<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Services\Interfaces\CategoryServiceInterface;
use App\Services\Interfaces\ProductServiceInterface;
use App\Services\Interfaces\BrandServiceInterface;
use App\Services\Interfaces\ReviewServiceInterface;
use Illuminate\Http\Request;
use App\Services\Interfaces\UserAddressServiceInterface;
use Illuminate\Support\Facades\Auth;

class ProductClientController extends Controller
{
    protected ProductServiceInterface $productService;
    protected CategoryServiceInterface $categoryService;
    protected BrandServiceInterface $brandService;
    protected ReviewServiceInterface $reviewService;
    protected UserAddressServiceInterface $userAddressService;

    public function __construct(
        ProductServiceInterface $productService,
        CategoryServiceInterface $categoryService,
        BrandServiceInterface $brandService,
        ReviewServiceInterface $reviewService,
        UserAddressServiceInterface $userAddressService
    ) {
        $this->productService = $productService;
        $this->categoryService = $categoryService;
        $this->brandService = $brandService;
        $this->reviewService = $reviewService;
        $this->userAddressService = $userAddressService;
    }
    public function showClient(Request $request)
    {
        $selectedCategory = $request->category ? $this->categoryService->with(['parent'])->find((int)$request->category) : null;
        if ($selectedCategory && !$selectedCategory->isActive()) {
            abort(404);
        }

        $request->merge(['status' => 'active']);
        $products = $this->productService->getFilteredProducts($request);
        $categories = $this->categoryService->getActiveWithChildren();
        $brands = $this->brandService->getActive();
        $selectedBrand = $brands->find($request->brand);
        return view('client.products.show', compact('products', 'categories', 'brands', 'selectedCategory', 'selectedBrand'));
    }
    public function productDetailClient($slug, $id)
    {
        $product = $this->productService->with(['category', 'specifications'])->findOrFail($id);
        if (!$product->isActive()) {
            abort(404);
        }
        if ($product->category && !$product->category->isActive()) {
            abort(404);
        }
        $seriesProducts = $this->productService->getProductsByCategory($product->category_id)->filter(fn($p) => $p->isActive());
        $relatedProducts = $this->productService->getProductsByBrand($product->brand_id, $product->id, 6)->filter(fn($p) => $p->isActive());
        $defaultAddress = $this->userAddressService->getDefaultAddressForUser(Auth::id());
        $reviewData = $this->reviewService->getReviewDetailsByProductId($id);

        return view('client.products.detail', compact('product', 'seriesProducts', 'relatedProducts', 'reviewData', 'defaultAddress'));
    }
}
