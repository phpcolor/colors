<h1 align="center">Bootstrap Colors</h1>
<p align="center">This package provides access to the color palettes used in Bootstrap CSS.</p>
<img src="Resources/colors.svg" alt="Bootstrap Colors" width="100%">

## Installation

```bash
composer require phpcolor/bootstrap-colors:^1.0
```

The package works standalone. Install `phpcolor/phpcolor` only when using `palette()`:

```bash
composer require phpcolor/phpcolor
```

## Usage

### Color names

```php
use PhpColor\Colors\Bootstrap\BootstrapColors as Bootstrap;

$colors = Bootstrap::colors();

$names = $colors->getNames(); 
// 'blue', 'indigo', 'purple', 'pink', 'red', 'orange'
// 'yellow', 'green', 'teal', 'cyan', 'gray'
```

### Color shades

```php
use PhpColor\Colors\Bootstrap\BootstrapColors as Bootstrap;

$colors = Bootstrap::colors();

$shades = $colors->getShades(); 
// 100,  200,  300,  400,  500,  600,  700,  800,  900
```

### Color values

```php
use PhpColor\Colors\Bootstrap\BootstrapColors as Bootstrap;

$colors = Bootstrap::colors();

echo $colors->teal;             // #20C997
echo $colors->teal();           // #20C997
echo $colors->teal(500);        // #20C997

echo $colors->get('teal');      // #20C997
echo $colors->get('teal', 500); // #20C997
```

### PHPColor palette

```php
use PhpColor\Color\Palette\ColorPaletteInterface;
use PhpColor\Colors\Bootstrap\BootstrapColors as Bootstrap;

$palette = Bootstrap::colors()->palette('blue');
assert($palette instanceof ColorPaletteInterface);

echo $palette->get(500)->toHex(); // #0d6efd
```

Calling `palette()` without `phpcolor/phpcolor` installed throws a `LogicException` with the installation command.

---

![Bootstrap Colors](Resources/colors.svg)

## Credits

The colors listed in this project are based on the colors used by [Bootstrap](https://getbootstrap.com). 

## License

This [PHPColor](https://phpcolor.dev) package is released under the [MIT license](LICENSE).
