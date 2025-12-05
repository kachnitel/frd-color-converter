<?php

namespace Kachnitel\ColorConverter;

/**
 * Utility class for color format conversion and luminance calculation.
 *
 * Supports conversion between hex, RGB, and HSL color formats,
 * and provides luminance-based light/dark detection.
 */
class ColorConverter
{
    /**
     * Convert hex color to RGB array.
     *
     * @param string $hex Hex color code with or without # prefix
     * @return array{r: int, g: int, b: int} RGB values (0-255)
     */
    public function hex2rgb(string $hex): array
    {
        $hex = str_replace('#', '', $hex);
        $length = strlen($hex);
        $rgb = [];
        for ($i = 0; $i < $length; $i += 2) {
            $rgb[] = hexdec(substr($hex, $i, 2));
        }
        return array_combine(['r', 'g', 'b'], $rgb);
    }

    /**
     * Convert hex color to HSL array.
     *
     * @param string $hex Hex color code with or without # prefix
     * @return array{h: int, s: int, l: int} HSL values (h: 0-360, s: 0-100, l: 0-100)
     */
    public function hex2hsl(string $hex): array
    {
        $rgb = $this->hex2rgb($hex);

        $r = $rgb['r'] / 255;
        $g = $rgb['g'] / 255;
        $b = $rgb['b'] / 255;

        $max = max($r, $g, $b);
        $min = min($r, $g, $b);

        $l = ($max + $min) / 2;
        $h = $s = 0;
        if ($max === $min) {
            $h = $s = 0;
        } else {
            $d = $max - $min;
            $s = $l > 0.5 ? $d / (2 - $max - $min) : $d / ($max + $min);
            switch ($max) {
                case $r:
                    $h = ($g - $b) / $d + ($g < $b ? 6 : 0);
                    break;
                case $g:
                    $h = ($b - $r) / $d + 2;
                    break;
                case $b:
                    $h = ($r - $g) / $d + 4;
                    break;
            }
            $h /= 6;
        }
        return [
            'h' => round($h * 360),
            's' => round($s * 100),
            'l' => round($l * 100)
        ];
    }

    /**
     * Determine if a color is light or dark based on its luminance.
     *
     * @param string $hex Hex color code with or without # prefix
     * @param int $threshold Luminance threshold (0-100, default 55)
     * @return bool True if the color is light, false if dark
     */
    public function isLight(string $hex, int $threshold = 55): bool
    {
        $luminance = $this->hex2hsl($hex)['l'];
        return $luminance > $threshold;
    }
}
