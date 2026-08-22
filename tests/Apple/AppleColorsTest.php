<?php

declare(strict_types=1);

/*
 * This file is part of the PHPColor library.
 *
 * (c) Simon André & Raphaël Geffroy
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace PhpColor\Colors\Tests\Apple;

use PhpColor\Color\Palette\ColorPaletteInterface;
use PhpColor\Colors\Apple\AppleColors;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(AppleColors::class)]
class AppleColorsTest extends TestCase
{
    protected function tearDown(): void
    {
        $files = new \ReflectionProperty(AppleColors::class, 'files');
        $files->setValue(null, []);
    }

    #[DataProvider('provideColorPalettes')]
    public function testCount(callable $provider): void
    {
        $colors = $provider();
        self::assertCount(13, $colors);
    }

    #[DataProvider('provideColorPalettes')]
    public function testGetColorNames(callable $provider): void
    {
        $expected = [
            'red',
            'orange',
            'yellow',
            'green',
            'mint',
            'teal',
            'cyan',
            'blue',
            'indigo',
            'purple',
            'pink',
            'brown',
            'gray',
        ];
        /** @var AppleColors $colors */
        $colors = $provider();
        self::assertEquals($expected, $colors->getNames());
    }

    /**
     * @return iterable<array<callable>>
     */
    public static function provideColorPalettes(): iterable
    {
        return [
            [AppleColors::iOS(...)],
            [AppleColors::iPadOS(...)],
            [AppleColors::macOS(...)],
            [AppleColors::tvOS(...)],
            [AppleColors::visionOS(...)],
            [AppleColors::watchOS(...)],
        ];
    }

    public function testIterator(): void
    {
        foreach (AppleColors::iOS() as $name => $color) {
            $this->assertEquals('red', $name);
            $this->assertEquals('#FF3B30', $color);
            break;
        }
    }

    public function testPalette(): void
    {
        $palette = AppleColors::iOS()->palette();

        self::assertInstanceOf(ColorPaletteInterface::class, $palette);
        self::assertSame('#ff3b30', $palette->get('red')->toHex());
        self::assertSame(13, $palette->count());
    }

    public function testGetter(): void
    {
        $colors = AppleColors::tvOS();

        self::assertTrue($colors->has('red'));
        self::assertStringStartsWith('#', $colors->get('red'));
        self::assertStringStartsWith('#', $colors->red);
    }

    public function testUnknownTheme(): void
    {
        self::expectException(\InvalidArgumentException::class);
        self::expectExceptionMessage('The theme "sepia" does not exist.');

        AppleColors::iOS('sepia');
    }

    public function testMissingThemeData(): void
    {
        $files = new \ReflectionProperty(AppleColors::class, 'files');
        $files->setValue(null, ['iOS' => []]);

        self::expectException(\RuntimeException::class);
        self::expectExceptionMessage('Theme "light" not found in file "iOS".');

        AppleColors::iOS();
    }

    public function testInvalidPaletteData(): void
    {
        $files = new \ReflectionProperty(AppleColors::class, 'files');
        $files->setValue(null, ['visionOS' => 'invalid']);

        self::expectException(\RuntimeException::class);
        self::expectExceptionMessage('Invalid data structure in file "visionOS".');

        AppleColors::visionOS();
    }

    public function testUnknownColor(): void
    {
        self::expectException(\InvalidArgumentException::class);
        self::expectExceptionMessage('The color "unknown" does not exist.');

        AppleColors::iOS()->get('unknown');
    }

    public function testSetter(): void
    {
        $colors = AppleColors::tvOS();
        self::expectException(\BadMethodCallException::class);
        $colors->red = '#FF0000';
    }
}
