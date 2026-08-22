<h1 align="center">Tailwind Colors</h1>
<p align="center">This package provides access to the color palettes used in Tailwind interfaces.</p>
<img src="Resources/colors.svg" alt="Tailwind Colors" width="100%">

## Installation

```bash
composer require phpcolor/tailwind-colors:^1.0
```

The package works standalone. Install `phpcolor/phpcolor` only when using `palette()`:

```bash
composer require phpcolor/phpcolor
```

## Usage

### Color names

```php
use PhpColor\Colors\Tailwind\TailwindColors as Tailwind;

$colors = Tailwind::colors();

$names = $colors->getNames();
// 'slate', 'gray', 'zinc', 'neutral', 'stone', 'red', 'orange',
// 'amber', 'yellow', 'lime', 'green', 'emerald', 'teal', 'cyan',
// 'sky', 'blue', 'indigo', 'violet', 'purple', 'fuchsia', 'pink', 'rose'
```

### Color shades

```php
use PhpColor\Colors\Tailwind\TailwindColors as Tailwind;

$colors = Tailwind::colors();

$shades = $colors->getShades(); 
// 50,  100,  200,  300,  400,  500,  600,  700,  800,  900,  950
```

### Color values

```php
use PhpColor\Colors\Tailwind\TailwindColors as Tailwind;

$colors = Tailwind::colors();

echo $colors->teal;             // #14B8A6
echo $colors->teal();           // #14B8A6
echo $colors->teal(500);        // #14B8A6

echo $colors->get('teal');      // #14B8A6
echo $colors->get('teal', 500); // #14B8A6
```

### PHPColor palette

```php
use PhpColor\Color\Palette\ColorPaletteInterface;
use PhpColor\Colors\Tailwind\TailwindColors as Tailwind;

$palette = Tailwind::colors()->palette('teal');
assert($palette instanceof ColorPaletteInterface);

echo $palette->get(500)->toHex(); // #14b8a6
```

Calling `palette()` without `phpcolor/phpcolor` installed throws a `LogicException` with the installation command.

---

![Tailwind Colors](Resources/colors.svg)

## Credits

The colors listed in this project are based on the colors used by [TailwindCss](https://tailwindcss.com). 

## License

This [PHPColor](https://phpcolor.dev) package is released under the [MIT license](LICENSE).
