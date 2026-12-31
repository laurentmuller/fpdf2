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

use fpdf\Enums\PdfFontName;
use fpdf\Enums\PdfFontStyle;
use fpdf\PdfException;

final class PdfDocWriteTest extends AbstractPdfDocTestCase
{
    public function testMultiLine(): void
    {
        $doc = $this->createDocument();
        $text = \str_repeat('This is a very long text to use for multi lines. ', 20);
        $doc->write($text);
        self::assertSame(1, $doc->getPage());
    }

    public function testMultiLineNoSep(): void
    {
        $doc = $this->createDocument();
        $text = \str_repeat('Thisisaverylongtexttouseformultilines', 20);
        $doc->write($text);
        self::assertSame(1, $doc->getPage());
    }

    public function testMultiLineWithX(): void
    {
        $doc = $this->createDocument();
        $text = \str_repeat('Thisisaverylongtexttouseformultilines', 20);
        $doc->setX(100);
        $doc->write($text);
        self::assertSame(1, $doc->getPage());
    }

    public function testUnderline(): void
    {
        $doc = $this->createDocument();
        $doc->setFont(PdfFontName::ARIAL, PdfFontStyle::UNDERLINE);
        $doc->write('');
        $doc->write('fake');
        self::assertSame(1, $doc->getPage());
    }

    public function testWithoutFont(): void
    {
        self::expectException(PdfException::class);
        self::expectExceptionMessageIsOrContains('No font is set.');
        $doc = $this->createDocument(true, false);
        $doc->write('fake');
    }
}
