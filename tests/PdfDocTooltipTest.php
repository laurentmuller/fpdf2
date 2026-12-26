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

namespace fpdf\Tests;

use fpdf\Enums\PdfDestination;
use fpdf\Enums\PdfTextAlignment;
use fpdf\PdfBorder;

final class PdfDocTooltipTest extends AbstractPdfDocTestCase
{
    public function testTooltip(): void
    {
        $x = 20;
        $y = 30;
        $width = 70;
        $height = 10;

        $doc = $this->createDocument();
        $doc->getWriter()->setCompression(false);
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

        $content = $doc->output(PdfDestination::STRING);
        self::assertStringContainsString('/Type /Annot /Subtype /Square /Rect', $content);
        self::assertStringContainsString('/Contents (Custom Tooltip)', $content);
        self::assertStringContainsString('/BS <</W 0>>', $content);
    }
}
