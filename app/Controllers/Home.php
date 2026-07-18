<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\TestimonialModel;

class Home extends BaseController
{
    public function index()
    {
        $productModel      = new ProductModel();
        $categoryModel     = new CategoryModel();
        $testimonialModel  = new TestimonialModel();

        $data = [
            'title'        => 'Omah Nini - Toko Mainan Online Terpercaya',
            'featured'     => $productModel->getFeaturedProducts(8),
            'categories'   => $categoryModel->findAll(),
            'testimonials' => $testimonialModel->getPublished(),
        ];

        return view('frontend/home', $data);
    }

    public function guide()
    {
        return view('frontend/guide', [
            'title' => 'Panduan Berbelanja - Omah Nini',
        ]);
    }
}
