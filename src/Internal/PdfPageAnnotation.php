<?php

/*
 * This file is part of the FPDF2 package.
 *
 * (c) bibi.nu <bibi@bibi.nu>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace fpdf\Internal;

use fpdf\Enums\PdfAnnotationName;
use fpdf\Interfaces\PdfColorInterface;
use fpdf\PdfRectangle;
use fpdf\PdfWriter;

/**
 * Contains information about a page annotation.
 *
 * @internal
 */
final class PdfPageAnnotation extends AbstractPdfNumber
{
    /**
     * @param PdfRectangle       $rect    the rectangular area of the annotation
     * @param string             $text    the annotation text
     * @param ?string            $title   the optional annotation title
     * @param PdfAnnotationName  $name    the annotation name (icon)
     * @param ?PdfColorInterface $color   the optional annotation color or <code>null</code> for default (black)
     * @param bool               $tooltip true if the annotation is a tooltip
     */
    public function __construct(
        public readonly PdfRectangle $rect,
        public readonly string $text,
        public ?string $title = null,
        public PdfAnnotationName $name = PdfAnnotationName::NOTE,
        public ?PdfColorInterface $color = null,
        public bool $tooltip = false
    ) {
    }

    /**
     * Format this rectangular area.
     */
    public function formatRectangle(): string
    {
        return PdfWriter::sprintf(
            '%.2F %.2F %.2F %.2F',
            $this->rect->x,
            $this->rect->y,
            $this->rect->x + $this->rect->width,
            $this->rect->y - $this->rect->height
        );
    }

    public function getColorTag(): string
    {
        return $this->color?->getTag() ?? '';
    }

    /**
     * @phpstan-assert-if-true PdfColorInterface $this->color
     */
    public function isColor(): bool
    {
        return $this->color instanceof PdfColorInterface;
    }

    /**
     * @phpstan-assert-if-true non-empty-string $this->title
     */
    public function isTitle(): bool
    {
        return $this->isString($this->title);
    }
}
