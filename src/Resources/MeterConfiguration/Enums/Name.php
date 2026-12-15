<?php

namespace Chargebee\Resources\MeterConfiguration\Enums;

enum Name : string { 
    case USAGE_PDF_BREAKDOWN = "usage_pdf_breakdown";
    case UNKNOWN = "unknown";

    public static function tryFromValue(string $value): self {
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}
?>