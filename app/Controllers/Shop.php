<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Shop extends BaseController
{
    public function index(): string
    {
        $productModel = new ProductModel();
        $category     = (string) ($this->request->getGet('category') ?? 'all');
        $query        = (string) ($this->request->getGet('q') ?? '');
        $sort         = (string) ($this->request->getGet('sort') ?? 'featured');

        $allowedCategories = ['all', 'outerwear', 'tops', 'bottoms', 'accessories'];
        $activeCategory    = in_array(strtolower($category), $allowedCategories, true) ? strtolower($category) : 'all';

        $products = $productModel->filter($activeCategory, $query, $sort);

        return $this->renderPage('shop/index', [
            'activePage'      => 'shop',
            'pageTitle'       => 'Shop — 4SKWN Modern Streetwear',
            'metaDescription' => 'Katalog lengkap 4SKWN: outerwear teknis, oversized t-shirt, cargo pants, dan aksesori streetwear monokrom.',
            'products'        => $products,
            'activeCategory'  => $activeCategory,
            'searchQuery'     => $query,
            'sortBy'          => $sort,
        ]);
    }
}
