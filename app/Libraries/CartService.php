<?php

namespace App\Libraries;

use App\Models\ProductModel;
use CodeIgniter\Session\Session;

/**
 * CartService — Mengelola keranjang belanja, promo, dan simulasi order via CI4 Session.
 */
class CartService
{
    public const CART_SESSION_KEY  = 'skwn_cart_v1';
    public const PROMO_SESSION_KEY = 'skwn_promo_v1';
    public const ORDER_SESSION_KEY = 'skwn_last_order_v1';

    private Session $session;

    public function __construct(?Session $session = null)
    {
        $this->session = $session ?? session();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getItems(): array
    {
        $items = $this->session->get(self::CART_SESSION_KEY);

        return is_array($items) ? array_values($items) : [];
    }

    public function getCount(): int
    {
        $total = 0;
        foreach ($this->getItems() as $item) {
            $total += (int) ($item['qty'] ?? 0);
        }

        return $total;
    }

    /**
     * @param array<string, mixed> $product
     */
    public function addItem(array $product, ?string $color = null, ?string $size = null, int $qty = 1): void
    {
        $qty   = max(1, min(20, $qty));
        $sizes = $product['sizes'] ?? ['L'];
        $size  = ($size !== null && in_array($size, $sizes, true)) ? $size : ($sizes[0] ?? 'L');

        $colors       = $product['colors'] ?? [];
        $matchedColor = null;
        if ($color !== null && $color !== '') {
            foreach ($colors as $c) {
                if (strcasecmp($c['name'], $color) === 0) {
                    $matchedColor = $c;
                    break;
                }
            }
        }
        $matchedColor ??= $colors[0] ?? ['name' => 'Obsidian Black', 'image' => $product['image']];
        $colorName = $matchedColor['name'];
        $itemImage = $matchedColor['image'] ?? $product['image'];

        $cart  = $this->getItems();
        $found = false;
        foreach ($cart as &$item) {
            if ($item['id'] === $product['id'] && $item['size'] === $size && $item['color'] === $colorName) {
                $item['qty'] = min(20, (int) $item['qty'] + $qty);
                $found       = true;
                break;
            }
        }
        unset($item);

        if (! $found) {
            $cart[] = [
                'id'    => $product['id'],
                'name'  => $product['name'],
                'price' => (int) $product['price'],
                'image' => $itemImage,
                'size'  => $size,
                'color' => $colorName,
                'qty'   => $qty,
            ];
        }

        $this->session->set(self::CART_SESSION_KEY, $cart);
    }

    public function updateQty(int $index, int $qty): void
    {
        $cart = $this->getItems();
        if (! isset($cart[$index])) {
            return;
        }

        $cart[$index]['qty'] = max(1, min(20, $qty));
        $this->session->set(self::CART_SESSION_KEY, $cart);
    }

    public function removeItem(int $index): void
    {
        $cart = $this->getItems();
        if (! isset($cart[$index])) {
            return;
        }

        array_splice($cart, $index, 1);
        $this->session->set(self::CART_SESSION_KEY, array_values($cart));
    }

    public function clear(): void
    {
        $this->session->remove(self::CART_SESSION_KEY);
        $this->session->remove(self::PROMO_SESSION_KEY);
    }

    public function applyPromo(string $code): bool
    {
        $normalized = strtoupper(trim($code));
        if ($normalized === ProductModel::BRAND['promoCode']) {
            $this->session->set(self::PROMO_SESSION_KEY, $normalized);

            return true;
        }

        $this->session->remove(self::PROMO_SESSION_KEY);

        return false;
    }

    public function getAppliedPromo(): ?string
    {
        $code = $this->session->get(self::PROMO_SESSION_KEY);

        return is_string($code) && $code === ProductModel::BRAND['promoCode'] ? $code : null;
    }

    /**
     * @return array<string, mixed>
     */
    public function getSummary(string $shippingMethod = 'regular'): array
    {
        $items    = $this->getItems();
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += (int) $item['price'] * (int) $item['qty'];
        }

        $threshold    = ProductModel::BRAND['freeShippingThreshold'];
        $remaining    = max(0, $threshold - $subtotal);
        $progressPct  = $threshold > 0 ? min(100, (int) round(($subtotal / $threshold) * 100)) : 100;
        $promoCode    = $this->getAppliedPromo();
        $discount     = $promoCode !== null ? (int) round($subtotal * ProductModel::BRAND['promoDiscountRate']) : 0;
        $regularCost  = $subtotal >= $threshold ? 0 : ProductModel::BRAND['shippingFlatRate'];
        $shippingCost = $shippingMethod === 'express' ? ProductModel::BRAND['expressShippingRate'] : $regularCost;
        $total        = max(0, $subtotal - $discount + $shippingCost);

        return [
            'subtotal'                => $subtotal,
            'promoCode'               => $promoCode,
            'discount'                => $discount,
            'regularShippingCost'     => $regularCost,
            'expressShippingCost'     => ProductModel::BRAND['expressShippingRate'],
            'shippingCost'            => $shippingCost,
            'freeShippingThreshold'   => $threshold,
            'remainingForFreeShip'    => $remaining,
            'freeShipProgressPct'     => $progressPct,
            'total'                   => $total,
        ];
    }

    /**
     * @param array<string, mixed> $order
     */
    public function saveLastOrder(array $order): void
    {
        $this->session->set(self::ORDER_SESSION_KEY, $order);
    }

    /**
     * @return array<string, mixed>
     */
    public function getLastOrder(): array
    {
        $order = $this->session->get(self::ORDER_SESSION_KEY);
        if (is_array($order)) {
            $order['isDemo'] = false;

            return $order;
        }

        return [
            'isDemo'        => true,
            'orderId'       => '4SKWN-2026-DEMO',
            'date'          => date('d F Y'),
            'customer'      => [
                'name'    => 'Pengunjung Prototype',
                'email'   => 'demo@4skwn.example',
                'phone'   => '0812-0000-0000',
                'address' => 'Jl. Senopati No. 48',
                'city'    => 'Jakarta Selatan',
                'postal'  => '12190',
            ],
            'paymentMethod' => 'Virtual Account (Simulasi)',
            'discount'      => 0,
            'promoCode'     => null,
            'shippingCost'  => 0,
            'total'         => 899000,
            'items'         => [
                [
                    'name'  => 'UTILITY HOODIE',
                    'color' => 'Obsidian Black',
                    'size'  => 'L',
                    'qty'   => 1,
                    'price' => 899000,
                ],
            ],
        ];
    }
}
