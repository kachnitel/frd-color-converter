<?php

namespace Kachnitel\ColorConverter\Tests;

use Kachnitel\ColorConverter\ColorConverter;
use PHPUnit\Framework\TestCase;

class ColorConverterTest extends TestCase
{
    public static function hex2hslProvider(): array
    {
        return [
            ['#000000', ['h' => 0, 's' => 0, 'l' => 0]],
            ['#ffffff', ['h' => 0, 's' => 0, 'l' => 100]],
            ['#808080', ['h' => 0, 's' => 0, 'l' => 50]],
            ['#ff0000', ['h' => 0, 's' => 100, 'l' => 50]],
            ['#00ff00', ['h' => 120, 's' => 100, 'l' => 50]],
        ];
    }

    /**
     * @dataProvider hex2hslProvider
     */
    public function testHex2hsl(string $hex, array $expected): void
    {
        $converter = new ColorConverter();

        $this->assertEquals(
            $expected,
            $converter->hex2hsl($hex)
        );
    }

    public function testHex2rgb(): void
    {
        $converter = new ColorConverter();

        $this->assertEquals(
            ['r' => 0, 'g' => 0, 'b' => 0],
            $converter->hex2rgb('#000000')
        );

        $this->assertEquals(
            ['r' => 255, 'g' => 255, 'b' => 255],
            $converter->hex2rgb('#ffffff')
        );
    }

    public function testIsLight(): void
    {
        $converter = new ColorConverter();

        $this->assertTrue($converter->isLight('#ffffff'));
        $this->assertFalse($converter->isLight('#000000'));
        $this->assertFalse($converter->isLight('#808080'));
        $this->assertFalse($converter->isLight('#ff0000'));
        $this->assertTrue($converter->isLight('#00ff00', 49));
        $this->assertFalse($converter->isLight('#00ff00', 50));
    }
}
