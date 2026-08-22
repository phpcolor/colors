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

namespace PhpColor\Colors\Tests;

use Composer\Autoload\ClassLoader;
use PhpColor\Color\Palette\ColorPalette;
use PhpColor\Colors\Apple\AppleColors;
use PhpColor\Colors\Bootstrap\BootstrapColors;
use PhpColor\Colors\Dracula\DraculaColors;
use PhpColor\Colors\Material\MaterialColors;
use PhpColor\Colors\Nord\NordColors;
use PhpColor\Colors\OpenColor\OpenColorColors;
use PhpColor\Colors\Pico\PicoColors;
use PhpColor\Colors\Primer\PrimerColors;
use PhpColor\Colors\Tailwind\TailwindColors;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;

#[CoversClass(AppleColors::class)]
#[CoversClass(BootstrapColors::class)]
#[CoversClass(DraculaColors::class)]
#[CoversClass(MaterialColors::class)]
#[CoversClass(NordColors::class)]
#[CoversClass(OpenColorColors::class)]
#[CoversClass(PicoColors::class)]
#[CoversClass(PrimerColors::class)]
#[CoversClass(TailwindColors::class)]
final class OptionalPaletteDependencyTest extends TestCase
{
    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testPaletteMethodsExplainHowToInstallOptionalDependency(): void
    {
        $apple = AppleColors::iOS();
        $bootstrap = BootstrapColors::colors();
        $dracula = DraculaColors::colors();
        $material = MaterialColors::colors();
        $nord = NordColors::colors();
        $openColor = OpenColorColors::colors();
        $pico = PicoColors::colors();
        $primer = PrimerColors::colors();
        $tailwind = TailwindColors::colors();
        $calls = [
            static fn () => $apple->palette(),
            static fn () => $bootstrap->palette('blue'),
            static fn () => $dracula->palette(),
            static fn () => $material->palette('blue'),
            static fn () => $nord->palette(),
            static fn () => $openColor->palette('blue'),
            static fn () => $pico->palette('blue'),
            static fn () => $primer->palette('blue'),
            static fn () => $tailwind->palette('blue'),
        ];

        $paletteWasLoaded = class_exists(ColorPalette::class, false);

        $loaders = [];
        foreach (spl_autoload_functions() as $autoload) {
            if (is_array($autoload) && $autoload[0] instanceof ClassLoader) {
                $loaders[] = $autoload[0];
                $autoload[0]->unregister();
            }
        }

        $messages = [];
        try {
            foreach ($calls as $call) {
                try {
                    $call();
                    $messages[] = 'No exception was thrown.';
                } catch (\Throwable $exception) {
                    $messages[] = $exception::class.': '.$exception->getMessage();
                }
            }
        } finally {
            foreach ($loaders as $loader) {
                $loader->register();
            }
        }

        self::assertFalse($paletteWasLoaded);
        self::assertSame(
            array_fill(
                0,
                9,
                'LogicException: The palette() method requires phpcolor/phpcolor. Install it with "composer require phpcolor/phpcolor".',
            ),
            $messages,
        );
    }
}
