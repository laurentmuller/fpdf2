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
 * The PDF page mode enumeration.
 *
 * Specifying how the document shall be displayed when opened.
 *
 * @implements PdfEnumDefaultInterface<PdfPageMode>
 */
enum PdfPageMode: string implements PdfEnumDefaultInterface, PdfVersionProviderInterface
{
    use PdfEnumDefaultTrait;

    /** The full-screen mode, with no menu bar, window controls, or any other window visible. */
    case FULL_SCREEN = 'FullScreen';

    /**
     * The attachments panel is visible.
     *
     * Require PDF 1.6.
     */
    case USE_ATTACHMENTS = 'UseAttachments';

    /** Neither document outline nor thumbnail image are visible (default value). */
    #[EnumCase(extras: [self::NAME => true])]
    case USE_NONE = 'UseNone';

    /**
     * The optional content group panel is visible.
     *
     * Require PDF 1.5.
     */
    case USE_OC = 'UseOC';

    /** The document outline is visible. */
    case USE_OUTLINES = 'UseOutlines';

    /** The thumbnail image is visible. */
    case USE_THUMBS = 'UseThumbs';

    #[\Override]
    public function getPdfVersion(): PdfVersion
    {
        return match ($this) {
            self::USE_OC => PdfVersion::VERSION_1_5,
            self::USE_ATTACHMENTS => PdfVersion::VERSION_1_6,
            default => PdfVersion::getDefault()
        };
    }
}
