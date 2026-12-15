<?php

namespace Chargebee\Resources\CreditRateOverride\Enums;

enum ScheduledOverrideConversionModel : string { 
    case UNIT = "unit";
    case PACKAGE = "package";
    case UNKNOWN = "unknown";

    public static function tryFromValue(string $value): self {
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}
?>