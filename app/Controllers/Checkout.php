<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

class Checkout extends BaseController
{
    public function index(): string
    {
        $items   = $this->cartService->getItems();
        $summary = $this->cartService->getSummary('regular');

        return $this->renderPage('checkout/index', [
            'activePage'      => 'cart',
            'pageTitle'       => 'Checkout — 4SKWN',
            'metaDescription' => 'Halaman checkout simulasi CodeIgniter 4 e-commerce 4SKWN.',
            'items'           => $items,
            'summary'         => $summary,
            'validation'      => session('validation_errors') ?? [],
        ]);
    }

    public function process(): RedirectResponse
    {
        $items = $this->cartService->getItems();
        if ($items === []) {
            return redirect()->to(site_url('cart'));
        }

        $rules = [
            'name'           => 'required|min_length[2]|max_length[120]',
            'email'          => 'required|valid_email|max_length[120]',
            'phone'          => 'required|min_length[6]|max_length[30]',
            'city'           => 'required|min_length[2]|max_length[80]',
            'address'        => 'required|min_length[5]|max_length[255]',
            'postal'         => 'required|min_length[3]|max_length[15]',
            'shippingMethod' => 'required|in_list[regular,express]',
            'paymentMethod'  => 'required|in_list[Virtual Account Bank Transfer,COD (Bayar di Tempat)]',
            'vaBank'         => 'permit_empty|in_list[BCA,BNI,MANDIRI,BRI]',
        ];

        $messages = [
            'name'    => ['required' => 'Masukkan nama lengkap penerima.'],
            'email'   => ['required' => 'Masukkan alamat email.', 'valid_email' => 'Masukkan alamat email yang valid.'],
            'phone'   => ['required' => 'Masukkan nomor telepon aktif.'],
            'city'    => ['required' => 'Masukkan kota tujuan.'],
            'address' => ['required' => 'Masukkan alamat pengiriman lengkap.'],
            'postal'  => ['required' => 'Masukkan kode pos.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('validation_errors', $this->validator->getErrors());
        }

        $shippingMethod = (string) $this->request->getPost('shippingMethod');
        $paymentMethod  = (string) $this->request->getPost('paymentMethod');
        $vaBank         = (string) ($this->request->getPost('vaBank') ?: 'BCA');
        $vaPrefixes     = [
            'BCA'     => '8804 0812 3456 7890',
            'BNI'     => '8808 0812 3456 7890',
            'MANDIRI' => '8902 0812 3456 7890',
            'BRI'     => '8881 0812 3456 7890',
        ];
        $paymentDisplay = $paymentMethod === 'Virtual Account Bank Transfer'
            ? 'Virtual Account — ' . $vaBank
            : $paymentMethod;
        $summary        = $this->cartService->getSummary($shippingMethod);
        $orderId        = '4SKWN-2026-' . random_int(1000, 9999);

        $simulatedOrder = [
            'orderId'       => $orderId,
            'date'          => date('d F Y'),
            'customer'      => [
                'name'    => trim((string) $this->request->getPost('name')),
                'email'   => trim((string) $this->request->getPost('email')),
                'phone'   => trim((string) $this->request->getPost('phone')),
                'address' => trim((string) $this->request->getPost('address')),
                'city'    => trim((string) $this->request->getPost('city')),
                'postal'  => trim((string) $this->request->getPost('postal')),
            ],
            'paymentMethod' => $paymentDisplay,
            'vaBank'        => $paymentMethod === 'Virtual Account Bank Transfer' ? $vaBank : null,
            'vaNumber'      => $paymentMethod === 'Virtual Account Bank Transfer' ? ($vaPrefixes[$vaBank] ?? $vaPrefixes['BCA']) : null,
            'promoCode'     => $summary['promoCode'],
            'discount'      => $summary['discount'],
            'shippingCost'  => $summary['shippingCost'],
            'total'         => $summary['total'],
            'items'         => $items,
        ];

        $this->cartService->saveLastOrder($simulatedOrder);
        $this->cartService->clear();

        return redirect()->to(site_url('order-confirmation'));
    }
}
