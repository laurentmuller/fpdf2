# Tooltips

Since version 4.3.16, tooltips can be added within the `PdfDocument`.

**Definition:**

```php
tooltip(
    string $text,
    ?float $x = null,
    ?float $y = null,
    ?float $width = null,
    ?float $height = null
)
```

**Parameters:**

- `$text`: The tooltip text.
- `$x`: The abscissa of the upper-left corner or `null` to use the current
  abscissa.
- `$y`: The ordinate of the upper-left corner or `null` to use the current
  ordinate.
- `$width`: The width of the tooltip or `null` to compute the text width.
- `$height`: The height of the tooltip or `null` to use the default line
  height.

**Example:**

```php
use fpdf\PdfDocument;
use fpdf\Enums\PdfDestination;

$x = 20;
$y = 30;
$width = 70;
$height = 10;

$doc->setFontSizeInPoint(12);
$doc->setXY($x, $y);

$doc->cell(
    width: $width,
    height: $height,
    text: 'Custom Cell',
    border: PdfBorder::all(),
    align: PdfTextAlignment::CENTER,
);

$doc->tooltip(
    text: 'Custom Tooltip',
    x: $x,
    y: $y,
    width: $width,
    height: $height,
);

$doc->output();
```

**Result:**

![Result](images/tooltip.png)

**See also:**

- [Examples](examples.md)
- [Home](../README.md)
