<?php

namespace App\Controllers;

use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Product extends BaseController
{
    public function show(string $id = ''): string
    {
        $productModel = new ProductModel();
        $queryId      = (string) ($this->request->getGet('id') ?? '');
        $targetId     = $id !== '' ? $id : $queryId;

        if ($targetId === '') {
            $all     = $productModel->all();
            $product = $all[0];
        } else {
            $product = $productModel->find($targetId);
            if ($product === null) {
                throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
            }
        }

        $requestedColor = (string) ($this->request->getGet('color') ?? '');
        $colors         = $product['colors'] ?? [];
        $selectedColor  = $colors[0] ?? ['name' => 'Obsidian Black', 'hex' => '#0A0A0A', 'image' => $product['image']];

        if ($requestedColor !== '') {
            foreach ($colors as $c) {
                if (strcasecmp($c['name'], $requestedColor) === 0) {
                    $selectedColor = $c;
                    break;
                }
            }
        }

        return $this->renderPage('product/show', [
            'activePage'      => 'shop',
            'pageTitle'       => $product['name'] . ' — 4SKWN',
            'metaDescription' => $product['description'],
            'product'         => $product,
            'selectedColor'   => $selectedColor,
            'relatedProducts' => $productModel->related($product['id'], 4),
        ]);
    }
}
