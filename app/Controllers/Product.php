<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\ProductImageModel;
use App\Models\CategoryModel;
use App\Models\ReviewModel;
use App\Models\WishlistModel;

class Product extends BaseController
{
    protected $productModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $categoryId = $this->request->getGet('category');
        $minPrice   = $this->request->getGet('min_price');
        $maxPrice   = $this->request->getGet('max_price');
        $search     = $this->request->getGet('search');

        $builder = $this->productModel->filterProducts($categoryId, $minPrice, $maxPrice, $search);

        $data = [
            'title'      => 'Produk - Omah Nini',
            'products'   => $builder->paginate(12),
            'pager'      => $this->productModel->pager,
            'categories' => $this->categoryModel->findAll(),
            'filters'    => [
                'category'  => $categoryId,
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
                'search'    => $search,
            ],
        ];

        return view('frontend/products/index', $data);
    }

    public function detail($slug)
    {
        $product = $this->productModel->select('products.*, categories.name as category_name')
                        ->join('categories', 'categories.id = products.category_id', 'left')
                        ->where('products.slug', $slug)
                        ->first();

        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        $imageModel   = new ProductImageModel();
        $reviewModel  = new ReviewModel();
        $wishlistModel= new WishlistModel();
        $userId       = (int) session()->get('user_id');

        $related = $this->productModel
                        ->select('products.*, categories.name as category_name')
                        ->join('categories', 'categories.id = products.category_id', 'left')
                        ->where('products.category_id', $product['category_id'])
                        ->where('products.id !=', $product['id'])
                        ->limit(4)
                        ->findAll();

        $data = [
            'title'          => $product['name'] . ' - Omah Nini',
            'product'        => $product,
            'images'         => $imageModel->getByProduct($product['id']),
            'related'        => $related,
            'reviews'        => $reviewModel->getByProduct($product['id']),
            'avgRating'      => $reviewModel->avgRating($product['id']),
            'reviewCount'    => $reviewModel->countByProduct($product['id']),
            'isWishlisted'   => $userId ? $wishlistModel->isWishlisted($userId, $product['id']) : false,
        ];

        return view('frontend/products/detail', $data);
    }
}
