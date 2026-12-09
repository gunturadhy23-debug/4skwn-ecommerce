<?php

namespace App\Controllers;

class OrderConfirmation extends BaseController
{
    public function index(): string
    {
        $order = $this->cartService->getLastOrder();

        return $this->renderPage('order/confirmation', [
            'activePage'      => 'cart',
            'pageTitle'       => 'Konfirmasi Pesanan — 4SKWN',
            'metaDescription' => 'Halaman konfirmasi pesanan simulasi CodeIgniter 4 e-commerce 4SKWN.',
            'order'           => $order,
        ]);
    }
}
