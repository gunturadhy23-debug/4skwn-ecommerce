<?php

if (! function_exists('format_idr')) {
    /**
     * Format angka menjadi mata uang Rupiah (contoh: Rp 899.000).
     */
    function format_idr(int|float $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('feature_icon_svg')) {
    /**
     * Mengembalikan ikon SVG minimalis berdasarkan tipe fitur produk.
     */
    function feature_icon_svg(string $type): string
    {
        $icons = [
            'water'  => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>',
            'pocket' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><rect x="4" y="4" width="16" height="16"/><path d="M4 10h16"/><path d="M9 14h6"/></svg>',
            'fit'    => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M4 8V4h4M20 8V4h-4M4 16v4h4M20 16v4h-4"/><circle cx="12" cy="12" r="2.5"/></svg>',
            'fabric' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M3 7l9-4 9 4-9 4-9-4z"/><path d="M3 12l9 4 9-4"/><path d="M3 17l9 4 9-4"/></svg>',
            'stitch' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M4 12h3m3 0h4m3 0h3"/><rect x="3" y="5" width="18" height="14"/></svg>',
        ];

        return $icons[$type] ?? $icons['fit'];
    }
}
