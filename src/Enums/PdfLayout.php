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

namespace fpdf\Enums;

use Elao\Enum\Attribute\EnumCase;
use fpdf\Interfaces\PdfEnumDefaultInterface;
use fpdf\Interfaces\PdfVersionProviderInterface;
use fpdf\Traits\PdfEnumDefaultTrait;

/**
 * The PDF display layout enumeration.
 *
 * @implements PdfEnumDefaultInterface<PdfLayout>
 */
enum PdfLayout: string implements PdfEnumDefaultInterface, PdfVersionProviderInterface
{
    use PdfEnumDefaultTrait;

    /** This layout is not outputted at all (default value). */
    #[EnumCase(extras: [self::NAME => true])]
    case DEFAULT = '';

    /** Displays pages in one column. */
    case ONE_COLUMN = 'OneColumn';

    /** Displays one page at a time. */
    case SINGLE_PAGE = 'SinglePage';

    /** Displays pages in two columns, with odd-numbered pages on the left. */
    case TWO_COLUMN_LEFT = 'TwoColumnLeft';

    /** Displays pages in two columns, with odd-numbered pages on the right. */
    case TWO_COLUMN_RIGHT = 'TwoColumnRight';

    /**
     * Displays two pages at a time, with odd-numbered pages on the left.
     *
     * Require PDF 1.5.
     */
    case TWO_PAGE_LEFT = 'TwoPageLeft';

    /**
     * Displays two pages at a time, with odd-numbered pages on the right.
     *
     * Require PDF 1.5.
     */
    case TWO_PAGE_RIGHT = 'TwoPageRight';

    #[\Override]
    public function getPdfVersion(): PdfVersion
    {
        return match ($this) {
            self::TWO_PAGE_LEFT,
            self::TWO_PAGE_RIGHT => PdfVersion::VERSION_1_5,
            default => PdfVersion::getDefault()
        };
    }
}
