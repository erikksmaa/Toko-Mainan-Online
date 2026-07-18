<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Cart extends BaseController
{
    public function index()
    {
        $cart = session()->get('cart') ?? [];

        $data = [
            'title' => 'Keranjang Belanja - Omah Nini',
            'cart'  => $cart,
            'total' => $this->calculateTotal($cart),
        ];

        return view('frontend/cart/index', $data);
    }

    public function add()
    {
        $productId   = $this->request->getPost('product_id');
        $qty         = (int) ($this->request->getPost('quantity') ?? 1);
        $variantJson = $this->request->getPost('variant') ?? ''; // JSON string e.g. {"Panjang":"3Meter"}

        $productModel = new ProductModel();
        $product      = $productModel->find($productId);

        if (!$product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        if ($qty < 1) $qty = 1;
        if ($qty > $product['stock']) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi.');
        }

        // Decode variant & parse to readable string
        $variantData  = $variantJson ? json_decode($variantJson, true) : [];
        $variantStr   = '';
        if (!empty($variantData) && is_array($variantData)) {
            $parts = [];
            foreach ($variantData as $k => $v) {
                $parts[] = ucfirst($k) . ': ' . $v;
            }
            $variantStr = implode(', ', $parts);
        }

        // Unique cart key: product_id + variant hash (so different variants = different slots)
        $cartKey = $productId . ($variantStr ? '_' . md5($variantStr) : '');

        $cart = session()->get('cart') ?? [];

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['qty'] += $qty;
            if ($cart[$cartKey]['qty'] > $product['stock']) {
                $cart[$cartKey]['qty'] = $product['stock'];
            }
        } else {
            $cart[$cartKey] = [
                'id'      => $product['id'],
                'name'    => $product['name'],
                'price'   => $product['price'],
                'image'   => $product['image'],
                'slug'    => $product['slug'],
                'qty'     => $qty,
                'stock'   => $product['stock'],
                'variant' => $variantStr, // human-readable
            ];
        }

        session()->set('cart', $cart);

        return redirect()->to('/cart')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function update()
    {
        $items = $this->request->getPost('items');
        $cart  = session()->get('cart') ?? [];

        if ($items && is_array($items)) {
            foreach ($items as $id => $qty) {
                $qty = (int) $qty;
                if (isset($cart[$id])) {
                    if ($qty <= 0) {
                        unset($cart[$id]);
                    } else {
                        $cart[$id]['qty'] = min($qty, $cart[$id]['stock']);
                    }
                }
            }
        }

        session()->set('cart', $cart);
        return redirect()->to('/cart')->with('success', 'Keranjang berhasil diperbarui!');
    }

    public function remove($productId)
    {
        $cart = session()->get('cart') ?? [];

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->set('cart', $cart);
        }

        return redirect()->to('/cart')->with('success', 'Produk dihapus dari keranjang.');
    }

    private function calculateTotal($cart)
    {
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }
        return $total;
    }
}
