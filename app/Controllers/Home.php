<?php

namespace App\Controllers;

use App\Models\LookbookModel;
use App\Models\ProductModel;

class Home extends BaseController
{
    public function index(): string
    {
        $productModel  = new ProductModel();
        $lookbookModel = new LookbookModel();

        return $this->renderPage('home/index', [
            'activePage'       => 'home',
            'pageTitle'        => '4SKWN — Modern Streetwear Fashion',
            'heroSlides'       => $productModel->getHeroSlides(),
            'featuredProducts' => $productModel->featured(4),
            'showcaseProducts' => $productModel->showcase(),
            'lookbooks'        => array_slice($lookbookModel->all(), 0, 4),
            'newArrivals'      => $productModel->newArrivals(5),
        ]);
    }
}
