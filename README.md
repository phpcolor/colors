<h1 align="center">PHPColor - Colors</h1>
<p align="center">Repository for color palettes used in web interfaces.</p>
<img src="colors.svg" alt="Tailwind Colors" width="100%">

## Installation

Install every palette package through the monorepo package:

```bash
composer require phpcolor/colors:^1.0
```

Each package also remains available independently.

## Packages

| Name                                 | Composer install            | Description                                     | 
|--------------------------------------|-----------------------------|--------------------------------------------------|
| [Apple](src/Apple/README.md)         | `phpcolor/apple-colors`     | Apple color palettes & scales                    |
| [Bootstrap](src/Bootstrap/README.md) | `phpcolor/bootstrap-colors` | Bootstrap 5 color palettes & scales              |
| [Dracula](src/Dracula/README.md)     | `phpcolor/dracula-colors`   | Dracula dark theme color palette                 |
| [Material](src/Material/README.md)   | `phpcolor/material-colors`  | Material Design color palette                    |
| [Nord](src/Nord/README.md)           | `phpcolor/nord-colors`      | Nord arctic, north-bluish color scheme           |
| [Open Color](src/OpenColor/README.md)| `phpcolor/open-color`       | Open Color palette optimized for UI design       |
| [Pico](src/Pico/README.md)           | `phpcolor/pico-colors`      | Pico CSS color palettes & scales                 |
| [Primer](src/Primer/README.md)       | `phpcolor/primer-colors`    | Primer color palettes & scales                   |
| [Tailwind](src/Tailwind/README.md)   | `phpcolor/tailwind-colors`  | Tailwind CSS color palettes & scales             |

## PHPColor palettes

The packages work standalone and return hexadecimal strings through their existing APIs. The optional `palette()` methods return `PhpColor\Color\Palette\ColorPaletteInterface` objects:

```bash
composer require phpcolor/phpcolor
```

```php
use PhpColor\Colors\Dracula\DraculaColors;
use PhpColor\Colors\Tailwind\TailwindColors;

$dracula = DraculaColors::colors()->palette();
$blue = TailwindColors::colors()->palette('blue');

echo $dracula->get('purple')->toHex();
echo $blue->get(500)->toHex();
```

`phpcolor/phpcolor` is suggested, not required. Calling `palette()` without it throws a `LogicException` with the installation command.

## License

This [PHPColor](https://phpcolor.dev) project is released under the [MIT license](LICENSE).
