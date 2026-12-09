<?php

namespace App\Controllers;

use App\Models\ProductModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class Cart extends BaseController
{
    public function index(): string
    {
        $items   = $this->cartService->getItems();
        $summary = $this->cartService->getSummary('regular');

        return $this->renderPage('cart/index', [
            'activePage'      => 'cart',
            'pageTitle'       => 'Shopping Bag — 4SKWN',
            'metaDescription' => 'Kelola item belanja 4SKWN Anda sebelum menuju halaman checkout.',
            'items'           => $items,
            'summary'         => $summary,
        ]);
    }

    public function add(): ResponseInterface|RedirectResponse
    {
        $productId = (string) ($this->request->getPost('product_id') ?? '');
        $color     = $this->request->getPost('color');
        $size      = $this->request->getPost('size');
        $qty       = (int) ($this->request->getPost('qty') ?? 1);
        $buyNow    = (string) ($this->request->getPost('buy_now') ?? '') === '1';

        $productModel = new ProductModel();
        $product      = $productModel->find($productId);

        if ($product === null) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(404)->setJSON([
                    'ok'       => false,
                    'message'  => 'Produk tidak ditemukan.',
                    'csrfName' => csrf_token(),
                    'csrfHash' => csrf_hash(),
                ]);
            }

            return redirect()->to(site_url('shop'))->with('toast_message', 'Produk tidak ditemukan.');
        }

        $this->cartService->addItem(
            $product,
            is_string($color) ? $color : null,
            is_string($size) ? $size : null,
            $qty
        );

        $count   = $this->cartService->getCount();
        $message = $product['name'] . ' ditambahkan ke keranjang';

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'ok'        => true,
                'count'     => $count,
                'message'   => $message,
                'linkHref'  => site_url('cart'),
                'linkLabel' => 'Lihat Bag',
                'redirect'  => $buyNow ? site_url('checkout') : null,
                'csrfName'  => csrf_token(),
                'csrfHash'  => csrf_hash(),
            ]);
        }

        if ($buyNow) {
            return redirect()->to(site_url('checkout'));
        }

        return redirect()->back()
            ->with('toast_message', $message)
            ->with('toast_link_href', site_url('cart'))
            ->with('toast_link_label', 'Lihat Bag');
    }

    public function update(): RedirectResponse
    {
        $index  = (int) ($this->request->getPost('index') ?? -1);
        $action = (string) ($this->request->getPost('action') ?? '');
        $items  = $this->cartService->getItems();

        if (isset($items[$index])) {
            $currentQty = (int) $items[$index]['qty'];
            if ($action === 'inc') {
                $this->cartService->updateQty($index, $currentQty + 1);
            } elseif ($action === 'dec') {
                $this->cartService->updateQty($index, $currentQty - 1);
            } elseif ($this->request->getPost('qty') !== null) {
                $this->cartService->updateQty($index, (int) $this->request->getPost('qty'));
            }
        }

        return redirect()->to(site_url('cart'));
    }

    public function remove(): RedirectResponse
    {
        $index = (int) ($this->request->getPost('index') ?? -1);
        $this->cartService->removeItem($index);

        return redirect()->to(site_url('cart'))
            ->with('toast_message', 'Item dihapus dari Shopping Bag');
    }

    public function promo(): RedirectResponse
    {
        $code    = (string) ($this->request->getPost('promo_code') ?? '');
        $applied = $this->cartService->applyPromo($code);

        if ($applied) {
            return redirect()->to(site_url('cart'))
                ->with('promo_status', 'valid')
                ->with('promo_feedback', 'Kode 4SKWN10 diterapkan: Diskon 10% (aktif hingga checkout).');
        }

        return redirect()->to(site_url('cart'))
            ->with('promo_status', 'invalid')
            ->with('promo_feedback', 'Kode tidak valid. Gunakan 4SKWN10 untuk simulasi diskon.');
    }
}
