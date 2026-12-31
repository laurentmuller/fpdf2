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

namespace fpdf\Interfaces;

use fpdf\Enums\PdfVersion;

/**
 * Class implementing this interface provide a PdfVersion.
 */
interface PdfVersionProviderInterface
{
    /**
     * Gets the required PDF version.
     */
    public function getPdfVersion(): PdfVersion;
}
