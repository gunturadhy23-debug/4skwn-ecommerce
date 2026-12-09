<?php

namespace App\Controllers;

use App\Libraries\CartService;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Session\Session;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    /**
     * @var list<string>
     */
    protected $helpers = ['url', 'form', 'store'];

    protected Session $session;
    protected CartService $cartService;

    /**
     * @param CLIRequest|IncomingRequest $request
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->session     = service('session');
        $this->cartService = new CartService($this->session);
    }

    /**
     * Render view dengan data bersama (cartCount, activePage, meta).
     *
     * @param array<string, mixed> $data
     */
    protected function renderPage(string $view, array $data = []): string
    {
        $defaults = [
            'cartCount'       => $this->cartService->getCount(),
            'activePage'      => '',
            'pageTitle'       => '4SKWN — Modern Streetwear Fashion',
            'metaDescription' => '4SKWN adalah brand fashion streetwear modern berestetika minimalis monokrom. Jelajahi koleksi outerwear, atasan oversized, cargo pants, dan aksesori teknis.',
        ];

        return view($view, array_merge($defaults, $data));
    }
}
