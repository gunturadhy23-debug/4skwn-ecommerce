<?php

namespace App\Models;

/**
 * LookbookModel (In-Memory Array Model — Tanpa Database)
 * Menyediakan data editorial lookbook 4SKWN beserta produk terkait.
 */
class LookbookModel
{
    /**
     * @return list<array<string, mixed>>
     */
    public function all(): array
    {
        return [
            [
                'id'         => 'look-01',
                'title'      => 'LOOK 01 — MONOLITH SHELL',
                'season'     => 'DROP 01 / 2026',
                'caption'    => 'Utility Hoodie & Relaxed Cargo Pants dalam komposisi serba hitam.',
                'image'      => 'assets/img/lookbook/lookbook-1-v2.webp',
                'productIds' => ['utility-hoodie', 'cargo-pants'],
            ],
            [
                'id'         => 'look-02',
                'title'      => 'LOOK 02 — CONCRETE LAYER',
                'season'     => 'DROP 01 / 2026',
                'caption'    => 'Siluet anorak abu-abu dipadukan dengan Tech Bucket Hat hitam dan Cargo Pants.',
                'image'      => 'assets/img/lookbook/lookbook-2-v2.webp',
                'productIds' => ['bucket-hat', 'cargo-pants'],
            ],
            [
                'id'         => 'look-03',
                'title'      => 'LOOK 03 — BRUTALIST FIELD',
                'season'     => 'DROP 02 / 2026',
                'caption'    => 'Tech Cargo Jacket dengan siluet tegas di lanskap terbuka monokrom.',
                'image'      => 'assets/img/lookbook/lookbook-3-v2.webp',
                'productIds' => ['tech-cargo-jacket', 'cargo-pants'],
            ],
            [
                'id'         => 'look-04',
                'title'      => 'LOOK 04 — URBAN UTILITY',
                'season'     => 'DROP 02 / 2026',
                'caption'    => 'Boxy Crewneck berpadu dengan Utility Shoulder Bag dalam nuansa monokrom minimalis.',
                'image'      => 'assets/img/lookbook/lookbook-4-v2.webp',
                'productIds' => ['boxy-crewneck', 'shoulder-bag'],
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function allWithProducts(ProductModel $productModel): array
    {
        $looks = $this->all();
        foreach ($looks as &$look) {
            $tagged = [];
            foreach ($look['productIds'] as $pid) {
                $found = $productModel->find($pid);
                if ($found !== null) {
                    $tagged[] = $found;
                }
            }
            $look['products'] = $tagged;
        }
        unset($look);

        return $looks;
    }
}
