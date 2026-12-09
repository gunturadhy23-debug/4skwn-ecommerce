<?php

namespace App\Controllers;

use App\Models\LookbookModel;
use App\Models\ProductModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class Pages extends BaseController
{
    public function lookbook(): string
    {
        $productModel  = new ProductModel();
        $lookbookModel = new LookbookModel();

        return $this->renderPage('pages/lookbook', [
            'activePage'      => 'lookbook',
            'pageTitle'       => 'Lookbook — 4SKWN Editorial 2026',
            'metaDescription' => 'Editorial Lookbook 4SKWN 2026: siluet modern streetwear monokrom dan layering utilitas.',
            'lookbooks'       => $lookbookModel->allWithProducts($productModel),
        ]);
    }

    public function about(): string
    {
        return $this->renderPage('pages/about', [
            'activePage'      => 'about',
            'pageTitle'       => 'About Us — 4SKWN',
            'metaDescription' => 'Tentang brand 4SKWN: filosofi desain streetwear minimalis monokrom, material fungsional, dan karakter urban kontemporer.',
        ]);
    }

    public function contact(): string
    {
        return $this->renderPage('pages/contact', [
            'activePage'      => 'contact',
            'pageTitle'       => 'Contact & FAQ — 4SKWN',
            'metaDescription' => 'Hubungi tim 4SKWN atau baca pertanyaan yang sering diajukan seputar ukuran, pengiriman, dan prototype website.',
            'validation'      => session('contact_errors') ?? [],
        ]);
    }

    public function sendContact(): RedirectResponse
    {
        $rules = [
            'name'    => 'required|min_length[2]|max_length[100]',
            'email'   => 'required|valid_email|max_length[120]',
            'subject' => 'required|min_length[3]|max_length[150]',
            'message' => 'required|min_length[5]|max_length[2000]',
        ];

        $messages = [
            'name'    => ['required' => 'Masukkan nama Anda.'],
            'email'   => ['required' => 'Masukkan alamat email.', 'valid_email' => 'Masukkan email yang valid.'],
            'subject' => ['required' => 'Masukkan subjek pesan.'],
            'message' => ['required' => 'Tuliskan pesan Anda.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('contact_errors', $this->validator->getErrors());
        }

        return redirect()->to(site_url('contact'))
            ->with('contact_success', 'Pesan Anda telah diterima (simulasi CodeIgniter 4). Terima kasih telah menghubungi 4SKWN.');
    }

    public function subscribeNewsletter(): ResponseInterface|RedirectResponse
    {
        $rules = ['email' => 'required|valid_email'];

        if (! $this->validate($rules)) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(422)->setJSON([
                    'ok'       => false,
                    'message'  => 'Masukkan alamat email yang valid.',
                    'csrfName' => csrf_token(),
                    'csrfHash' => csrf_hash(),
                ]);
            }

            return redirect()->back()->with('toast_message', 'Masukkan alamat email newsletter yang valid.');
        }

        $msg = 'Terima kasih! Email Anda terdaftar (simulasi CodeIgniter 4).';

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'ok'       => true,
                'message'  => $msg,
                'csrfName' => csrf_token(),
                'csrfHash' => csrf_hash(),
            ]);
        }

        return redirect()->back()->with('toast_message', $msg);
    }

    public function designSystem(): string
    {
        $productModel = new ProductModel();
        $products     = $productModel->all();

        return $this->renderPage('pages/design_system', [
            'activePage'      => 'about',
            'pageTitle'       => 'Design System — 4SKWN',
            'metaDescription' => 'Dokumentasi visual Design System 4SKWN: palet warna monokrom, sistem tipografi, dan komponen UI reusable.',
            'sampleProduct'   => $products[0],
        ]);
    }

    public function error404(): string
    {
        $this->response->setStatusCode(404);

        return $this->renderPage('errors/custom_404', [
            'activePage' => '',
            'pageTitle'  => '404 Halaman Tidak Ditemukan — 4SKWN',
        ]);
    }
}
