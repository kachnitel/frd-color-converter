# Color Converter

Lightweight PHP library for color format conversion and luminance calculation.

## Features

- Convert hex colors to RGB
- Convert hex colors to HSL
- Determine if a color is light or dark based on luminance
- Pure PHP with no dependencies
- Fully tested

## Installation

```bash
composer require kachnitel/color-converter
```

## Usage

```php
use Kachnitel\ColorConverter\ColorConverter;

$converter = new ColorConverter();

// Convert hex to RGB
$rgb = $converter->hex2rgb('#ff5733');
// ['r' => 255, 'g' => 87, 'b' => 51]

// Convert hex to HSL
$hsl = $converter->hex2hsl('#ff5733');
// ['h' => 11, 's' => 100, 'l' => 60]

// Check if color is light or dark
$isLight = $converter->isLight('#ff5733');
// false (dark color)

// Custom threshold for light/dark detection
$isLight = $converter->isLight('#ff5733', 70);
// true (with higher threshold)
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

## License

MIT
