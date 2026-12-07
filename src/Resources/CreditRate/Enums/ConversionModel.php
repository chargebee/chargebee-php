<?php

namespace Chargebee\Resources\CreditRate\Enums;

enum ConversionModel : string { 
    case UNIT = "unit";
    case PACKAGE = "package";
    case UNKNOWN = "unknown";

    public static function tryFromValue(string $value): self {
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}
?>