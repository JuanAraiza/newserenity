<?php

namespace App\Support;

class AmenityIcon
{
    public static function keyForLabel(string $label): string
    {
        $text = mb_strtolower($label);

        return match (true) {
            str_contains($text, 'wifi'), str_contains($text, 'internet') => 'wifi',
            str_contains($text, 'pool'), str_contains($text, 'piscina'), str_contains($text, 'jacuzzi') => 'pool',
            str_contains($text, 'parking'), str_contains($text, 'garage'), str_contains($text, 'car') => 'parking',
            str_contains($text, 'air'), str_contains($text, 'acondicionado'), str_contains($text, 'a/c') => 'air',
            str_contains($text, 'kitchen'), str_contains($text, 'cocina') => 'kitchen',
            str_contains($text, 'pet'), str_contains($text, 'mascota') => 'pet',
            str_contains($text, 'tv'), str_contains($text, 'tele') => 'tv',
            str_contains($text, 'washer'), str_contains($text, 'laundry'), str_contains($text, 'lavadora') => 'laundry',
            str_contains($text, 'security'), str_contains($text, 'seguridad') => 'security',
            str_contains($text, 'garden'), str_contains($text, 'jardin'), str_contains($text, 'terraza'), str_contains($text, 'outdoor') => 'garden',
            default => 'generic',
        };
    }

    public static function svgForLabel(string $label, string $size = 'h-4 w-4'): string
    {
        return self::svg(self::keyForLabel($label), $size);
    }

    public static function svg(string $iconKey, string $size = 'h-4 w-4'): string
    {
        return match ($iconKey) {
            'wifi' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="'.$size.'" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2 8.82a16 16 0 0 1 20 0M5 12.5a11 11 0 0 1 14 0M8.5 16a6 6 0 0 1 7 0M12 20h.01"/></svg>',
            'pool' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="'.$size.'" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 17c1.2 1 2.4 1 3.6 0s2.4-1 3.6 0 2.4 1 3.6 0 2.4-1 3.6 0M7 4v6m0 0h4m-4 0 3-3m7 3V6"/></svg>',
            'parking' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="'.$size.'" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 20V4h6a4 4 0 0 1 0 8H7"/></svg>',
            'air' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="'.$size.'" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0 0-3-3m3 3 3-3M4 12h16"/></svg>',
            'kitchen' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="'.$size.'" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16v12H4zM8 3v3m8-3v3M8 10h.01M12 10h.01M16 10h.01"/></svg>',
            'pet' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="'.$size.'" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 11a3 3 0 1 0-3-3 3 3 0 0 0 3 3Zm8 0a3 3 0 1 0-3-3 3 3 0 0 0 3 3ZM4.5 17.5a3.5 3.5 0 0 1 4.5-3.3 7 7 0 0 0 6 0 3.5 3.5 0 1 1 4.5 3.3 10.5 10.5 0 0 1-15 0Z"/></svg>',
            'tv' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="'.$size.'" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18v12H3zM8 20h8"/></svg>',
            'laundry' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="'.$size.'" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 4h14v16H5zM8 8h.01M11 8h.01M12 17a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/></svg>',
            'security' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="'.$size.'" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3 5 6v5c0 5 3.4 8.8 7 10 3.6-1.2 7-5 7-10V6l-7-3Z"/></svg>',
            'garden' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="'.$size.'" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-7m0 0c-3 0-5-2-5-5 3 0 5 2 5 5Zm0 0c3 0 5-2 5-5-3 0-5 2-5 5Zm-6 7h12"/></svg>',
            default => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="'.$size.'" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/></svg>',
        };
    }
}
