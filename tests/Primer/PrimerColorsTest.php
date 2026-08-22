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

namespace PhpColor\Colors\Tests\Primer;

use PhpColor\Color\Palette\ColorPaletteInterface;
use PhpColor\Colors\Primer\PrimerColors;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(PrimerColors::class)]
class PrimerColorsTest extends TestCase
{
    public function testGetThemes(): void
    {
        $themes = PrimerColors::themes();

        self::assertCount(2, $themes);
        self::assertContains('light', $themes);
        self::assertContains('dark', $themes);
    }

    public function testRejectsUnknownTheme(): void
    {
        self::expectException(\InvalidArgumentException::class);
        self::expectExceptionMessage('The theme "sepia" does not exist.');

        PrimerColors::colors('sepia');
    }

    public function testGetColorNames(): void
    {
        $colors = PrimerColors::colors();
        $colorNames = $colors->getNames();

        self::assertCount(9, $colorNames);
        self::assertContains('coral', $colorNames);
        self::assertContains('gray', $colorNames);
    }

    public function testGetShades(): void
    {
        $colors = PrimerColors::colors();
        $shades = $colors->getShades('gray');

        self::assertCount(10, $shades);
        self::assertEquals(range(0, 9), $shades);
    }

    public function testCountColors(): void
    {
        $colors = PrimerColors::colors();

        self::assertCount(99, $colors);
    }

    public function testHasColor(): void
    {
        $colors = PrimerColors::colors();

        self::assertTrue($colors->has('red'));
        self::assertFalse($colors->has('unknown'));
    }

    public function testPalette(): void
    {
        $palette = PrimerColors::colors()->palette('coral');

        self::assertInstanceOf(ColorPaletteInterface::class, $palette);
        self::assertSame('#c4432b', $palette->get(5)->toHex());
        self::assertSame(10, $palette->count());
    }

    public function testPaletteRejectsUnknownColor(): void
    {
        self::expectException(\InvalidArgumentException::class);
        self::expectExceptionMessage('The color "unknown" does not exist.');

        PrimerColors::colors()->palette('unknown');
    }

    public function testGetColor(): void
    {
        $colors = PrimerColors::colors();

        self::assertTrue($colors->has('red'));
        self::assertStringStartsWith('#', $colors->get('red'));

        self::assertStringStartsWith('#', $colors->red);
    }

    public function testGetUnknownColor(): void
    {
        $colors = PrimerColors::colors();
        self::expectException(\InvalidArgumentException::class);
        $colors->get('unknown');
    }

    public function testGetUnknownShade(): void
    {
        $colors = PrimerColors::colors();
        self::expectException(\InvalidArgumentException::class);
        $colors->get('gray', 1000);
    }

    public function testIterator(): void
    {
        $colors = PrimerColors::colors();
        $iterated = iterator_to_array($colors);

        self::assertSame($colors->getNames(), array_keys($iterated));
        self::assertSame($colors->get('coral', 5), $iterated['coral'][5]);
    }

    public function testCallColor(): void
    {
        $colors = PrimerColors::colors();

        self::assertSame($colors->get('red'), $colors->red);
        self::assertSame($colors->get('red'), $colors->red());
        self::assertSame($colors->get('red', 3), $colors->red(3));
    }

    public function testCallUnknownColor(): void
    {
        $colors = PrimerColors::colors();
        self::expectException(\BadMethodCallException::class);
        /*
         * @phpstan-ignore-next-line
         */
        $colors->unknown();
    }

    public function testCallRejectsInvalidShadeType(): void
    {
        $colors = PrimerColors::colors();
        self::expectException(\InvalidArgumentException::class);
        self::expectExceptionMessage('The first argument of "red" must be an integer, "string" given.');
        /*
         * @phpstan-ignore-next-line
         */
        $colors->red('5');
    }

    public function testSetColor(): void
    {
        $colors = PrimerColors::colors();
        self::expectException(\BadMethodCallException::class);
        $colors->red = '#FF0000';
    }
}
