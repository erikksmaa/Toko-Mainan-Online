<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\ProductImageModel;
use App\Models\CategoryModel;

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
        $search   = $this->request->getGet('search') ?? '';
        $category = $this->request->getGet('category') ?? '';
        $featured = $this->request->getGet('featured') ?? '';

        $query = $this->productModel
            ->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->orderBy('products.created_at', 'DESC');

        if ($search)   $query->groupStart()->like('products.name', $search)->orLike('categories.name', $search)->groupEnd();
        if ($category) $query->where('products.category_id', $category);
        if ($featured === '1') $query->where('products.is_featured', 1);

        $products = $query->paginate(10 , 'products');

        $data = [
            'title'      => 'Manajemen Produk - Omah Nini',
            'products'   => $products,
            'pager'      => $this->productModel->pager,
            'categories' => $this->categoryModel->orderBy('name','ASC')->findAll(),
            'filters'    => compact('search', 'category', 'featured'),
        ];

        return view('admin/products/index', $data);
    }


    public function create()
    {
        return view('admin/products/form', [
            'title'      => 'Tambah Produk - Omah Nini',
            'product'    => null,
            'categories' => $this->categoryModel->findAll(),
            'images'     => [],
        ]);
    }

    public function store()
    {
        $rules = [
            'name'        => 'required|min_length[3]|max_length[200]',
            'category_id' => 'required|integer',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
            'image'       => 'uploaded[image]|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Upload main image
        $imageName = null;
        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $imageName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/products', $imageName);
        }

        $name = $this->request->getPost('name');
        $variantsRaw = $this->request->getPost('variants') ?? '';
        $variantsParsed = json_decode($variantsRaw, true);

        $this->productModel->save([
            'category_id' => $this->request->getPost('category_id'),
            'name'        => $name,
            'slug'        => url_title($name, '-', true) . '-' . time(),
            'description' => $this->request->getPost('description'),
            'price'       => $this->request->getPost('price'),
            'stock'       => $this->request->getPost('stock'),
            'image'       => $imageName,
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
            'variants'    => (!empty($variantsParsed) ? json_encode($variantsParsed) : null),
        ]);

        $productId = $this->productModel->getInsertID();

        // Upload additional images
        $additionalImages = $this->request->getFileMultiple('additional_images');
        if ($additionalImages) {
            $imageModel = new ProductImageModel();
            foreach ($additionalImages as $addImg) {
                if ($addImg->isValid() && !$addImg->hasMoved()) {
                    $addImgName = $addImg->getRandomName();
                    $addImg->move(FCPATH . 'uploads/products', $addImgName);
                    $imageModel->save([
                        'product_id' => $productId,
                        'image'      => $addImgName,
                    ]);
                }
            }
        }

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $product = $this->productModel->find($id);

        if (!$product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        $imageModel = new ProductImageModel();

        return view('admin/products/form', [
            'title'      => 'Edit Produk - Omah Nini',
            'product'    => $product,
            'categories' => $this->categoryModel->findAll(),
            'images'     => $imageModel->getByProduct($id),
        ]);
    }

    public function update($id)
    {
        $rules = [
            'name'        => 'required|min_length[3]|max_length[200]',
            'category_id' => 'required|integer',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
        ];

        // Only validate image if uploaded
        $file = $this->request->getFile('image');
        if ($file && $file->isValid()) {
            $rules['image'] = 'max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $product = $this->productModel->find($id);
        $imageName = $product['image'];

        // Upload new main image
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Delete old
            if ($imageName && file_exists(FCPATH . 'uploads/products/' . $imageName)) {
                unlink(FCPATH . 'uploads/products/' . $imageName);
            }
            $imageName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/products', $imageName);
        }

        $name = $this->request->getPost('name');
        $variantsRaw2 = $this->request->getPost('variants') ?? '';
        $variantsParsed2 = json_decode($variantsRaw2, true);

        $this->productModel->update($id, [
            'category_id' => $this->request->getPost('category_id'),
            'name'        => $name,
            'slug'        => url_title($name, '-', true) . '-' . $id,
            'description' => $this->request->getPost('description'),
            'price'       => $this->request->getPost('price'),
            'stock'       => $this->request->getPost('stock'),
            'image'       => $imageName,
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
            'variants'    => (!empty($variantsParsed2) ? json_encode($variantsParsed2) : null),
        ]);

        // Upload additional images
        $additionalImages = $this->request->getFileMultiple('additional_images');
        if ($additionalImages) {
            $imageModel = new ProductImageModel();
            foreach ($additionalImages as $addImg) {
                if ($addImg->isValid() && !$addImg->hasMoved()) {
                    $addImgName = $addImg->getRandomName();
                    $addImg->move(FCPATH . 'uploads/products', $addImgName);
                    $imageModel->save([
                        'product_id' => $id,
                        'image'      => $addImgName,
                    ]);
                }
            }
        }

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil diperbarui!');
    }

    public function delete($id)
    {
        $product = $this->productModel->find($id);

        if ($product) {
            // Delete main image
            if ($product['image'] && file_exists(FCPATH . 'uploads/products/' . $product['image'])) {
                unlink(FCPATH . 'uploads/products/' . $product['image']);
            }

            // Delete additional images
            $imageModel = new ProductImageModel();
            $images = $imageModel->getByProduct($id);
            foreach ($images as $img) {
                if (file_exists(FCPATH . 'uploads/products/' . $img['image'])) {
                    unlink(FCPATH . 'uploads/products/' . $img['image']);
                }
            }
            $imageModel->where('product_id', $id)->delete();

            $this->productModel->delete($id);
        }

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil dihapus!');
    }

    public function deleteImage($id)
    {
        $imageModel = new ProductImageModel();
        $image = $imageModel->find($id);

        if ($image) {
            if (file_exists(FCPATH . 'uploads/products/' . $image['image'])) {
                unlink(FCPATH . 'uploads/products/' . $image['image']);
            }
            $imageModel->delete($id);
        }

        return redirect()->back()->with('success', 'Gambar berhasil dihapus!');
    }
}
